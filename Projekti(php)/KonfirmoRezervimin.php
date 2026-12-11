<?php
require_once "db.php";
require_once "includes/auth.php";
require_once "includes/csrf.php";
require_once "includes/mail.php";
requireLogin();

$user_id = $_SESSION["user"]["id"];
$success = "";
$error   = "";


$lok_pranim = $_SESSION["lokacioni_pranimit"]  ?? "";
$lok_dorzim = $_SESSION["lokacioni_dorezimit"] ?? "";
$dat_pranim = $_SESSION["data_pranimit"]       ?? "";
$ora_pranim = $_SESSION["ora_pranimit"]        ?? "";
$dat_dorzim = $_SESSION["data_dorezimit"]      ?? "";
$ora_dorzim = $_SESSION["ora_dorezimit"]       ?? "";

if (empty($lok_pranim)) {
    header("Location: index.php");
    exit;
}


$makina_emri = urldecode(
    $_COOKIE["makina_fundit"]          ??
        ($_COOKIE["luxury_makina_fundit"]  ??
            ($_COOKIE["premium_makina_fundit"] ??
                ($_COOKIE["ultra_makina_fundit"]   ?? "")))
);
$makina_cmimi = (float)(
    $_COOKIE["makina_cmimi"]           ??
    ($_COOKIE["luxury_makina_cmimi"]   ??
        ($_COOKIE["premium_makina_cmimi"]  ??
            ($_COOKIE["ultra_makina_cmimi"]    ?? 0)))
);
$vetura_id_cookie = (int)($_COOKIE["makina_vetura_id"] ?? 0);
$rezervim_me_oferte = ($_COOKIE["rezervim_me_oferte"] ?? "") === "1";
$oferta_ditet = (int)($_COOKIE["oferta_ditet"] ?? 0);
$oferta_cmimi_total = (float)($_COOKIE["oferta_cmimi_total"] ?? 0);
$oferta_periudha = urldecode($_COOKIE["oferta_periudha"] ?? "");


$dt_pranim   = new DateTime($dat_pranim . " " . $ora_pranim);
$dt_dorzim   = new DateTime($dat_dorzim . " " . $ora_dorzim);
$diff        = $dt_pranim->diff($dt_dorzim);
$ditet       = max(1, $diff->days);
$cmimi_total = ($rezervim_me_oferte && $oferta_ditet === $ditet && $oferta_cmimi_total > 0)
    ? $oferta_cmimi_total
    : $ditet * $makina_cmimi;


$vetura_id  = null;
$vetura_row = null;
$db = getDB();

if ($db !== null) {
    try {
        if ($vetura_id_cookie > 0) {
            $stmt = $db->prepare("SELECT * FROM veturat WHERE id = ? LIMIT 1");
            $stmt->execute([$vetura_id_cookie]);
            $vetura_row = $stmt->fetch();
            $vetura_id  = $vetura_row ? $vetura_row["id"] : null;
        }
        if (!$vetura_id && !empty($makina_emri)) {
            $parts = explode(" ", $makina_emri, 2);
            $stmt  = $db->prepare("SELECT * FROM veturat WHERE marka = ? AND modeli = ? LIMIT 1");
            $stmt->execute([$parts[0] ?? "", $parts[1] ?? ""]);
            $vetura_row = $stmt->fetch();
            $vetura_id  = $vetura_row ? $vetura_row["id"] : null;
        }
    } catch (PDOException $e) {
        error_log("KonfirmoRezervimin DB lookup: " . $e->getMessage());
        $error = "Ndodhi një gabim gjatë leximit të të dhënave.";
    }
}

// RREGULLIM SIGURIE (V1/V2): çmimi llogaritet GJITHMONË në server nga databaza,
// kurrë nga cookie-t e klientit (makina_cmimi / oferta_cmimi_total).
if ($vetura_row && isset($vetura_row["cmimi_ditor"])) {
    $makina_cmimi = (float) $vetura_row["cmimi_ditor"];
    $cmimi_total  = $ditet * $makina_cmimi;
} else {
    // Vërejtja e 4.8: kur vetura nuk gjendet, nuk shfaqet kurrë çmimi nga cookie-ja.
    $makina_cmimi = 0;
    $cmimi_total  = 0;
}


$cmimi_usd = null;
$cmimi_gbp = null;
try {
    $api_url  = "https://api.exchangerate-api.com/v4/latest/EUR";
    $ctx      = stream_context_create(['http' => ['timeout' => 4]]);
    $response = @file_get_contents($api_url, false, $ctx);
    if ($response) {
        $rates    = json_decode($response, true);
        $usd_rate = $rates["rates"]["USD"] ?? null;
        $gbp_rate = $rates["rates"]["GBP"] ?? null;
        if ($usd_rate) $cmimi_usd = round($cmimi_total * $usd_rate, 0);
        if ($gbp_rate) $cmimi_gbp = round($cmimi_total * $gbp_rate, 0);
    }
} catch (Exception $e) {
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_verify(); // V8: refuzon POST pa token të vlefshëm (403)

    if ($db === null) {
        $error = "Lidhja me databazën dështoi. Kontrollo MySQL.";
    } elseif (!$vetura_id) {
        $error = "Vetura nuk u gjet. Kthehu dhe zgjidh sërish.";
    } elseif ((int)($vetura_row["disponueshme"] ?? 0) !== 1) {
        // N2: vetura e hequr nga oferta (disponueshme = 0) nuk mund të rezervohet.
        $error = "Kjo veturë nuk është e disponueshme për rezervim.";
    } else {
        try {

            $stmt = $db->prepare("
    SELECT COUNT(*) FROM rezervimet
    WHERE vetura_id = ?
      AND statusi != 'anuluar'
      AND data_pranimit < ?
      AND data_dorezimit > ?
");
            $stmt->execute([
                $vetura_id,
                $dat_dorzim . " " . $ora_dorzim,
                $dat_pranim . " " . $ora_pranim
            ]);
            $conflict = $stmt->fetchColumn();

            if ($conflict > 0) {
                $error = "⚠️ Kjo veturë është e rezervuar në këto data. Zgjidh data tjera.";
            } else {

                $stmt = $db->prepare("
                    INSERT INTO rezervimet
                        (user_id, vetura_id, lokacioni_pranimit, lokacioni_dorezimit,
                         data_pranimit, data_dorezimit, ditet, cmimi_total, statusi)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                ");
                $stmt->execute([
                    $user_id,
                    $vetura_id,
                    $lok_pranim,
                    $lok_dorzim,
                    $dat_pranim . " " . $ora_pranim,
                    $dat_dorzim . " " . $ora_dorzim,
                    $ditet,
                    $cmimi_total
                ]);


                unset(
                    $_SESSION["lokacioni_pranimit"],
                    $_SESSION["lokacioni_dorezimit"],
                    $_SESSION["data_pranimit"],
                    $_SESSION["ora_pranimit"],
                    $_SESSION["data_dorezimit"],
                    $_SESSION["ora_dorezimit"]
                );


                $user_email = $_SESSION["user"]["email"] ?? "";
                $user_emri  = htmlspecialchars($_SESSION["user"]["emri"] ?? "");
                $usd_txt = $cmimi_usd ? " (~\${$cmimi_usd})" : "";
                $gbp_txt = $cmimi_gbp ? " (~£{$cmimi_gbp})" : "";

                $subject  = "Konfirmim Rezervimi - Rent a Car Luxury";
                $body     = "Pershendetje {$user_emri},\n\n";
                $body    .= "Rezervimi juaj u krye me sukses!\n\n";
                $body    .= "Vetura      : {$makina_emri}\n";
                $body    .= "Pranim     : {$lok_pranim} - {$dat_pranim} {$ora_pranim}\n";
                $body    .= "Dorezim   : {$lok_dorzim} - {$dat_dorzim} {$ora_dorzim}\n";
                $body    .= "Dite          : {$ditet}\n";
                $body    .= "Cmimi      : {$cmimi_total}EUR{$usd_txt}{$gbp_txt}\n\n";
                $body    .= "Faleminderit qe zgjodhet Rent a Car Luxury!";
                [$mailSent, $mailError] = sendSmtpMail($user_email, $user_emri, $subject, $body);

                if ($mailSent) {
                    $success = "Rezervimi u konfirmua me sukses! Email konfirmimi u dergua tek {$user_email}.";
                } else {
                    $success = "Rezervimi u konfirmua me sukses, por email nuk u dergua.";
                    $error = $mailError;
                }
            }
        } catch (PDOException $e) {
            error_log("KonfirmoRezervimin insert: " . $e->getMessage() . " | user_id=" . $user_id . " | vetura_id=" . $vetura_id);
            $error = "Rezervimi nuk mund të përfundohej për momentin. Provo sërish.";
        }
    }
}
?>
<?php include "includes/header.php"; ?>

<main class="konfirmo-wrap" data-cmimi-eur="<?= (float)$cmimi_total ?>" data-need-usd="<?= !$cmimi_usd ? '1' : '0' ?>" data-need-gbp="<?= !$cmimi_gbp ? '1' : '0' ?>">
    <div class="konfirmo-box">

        <h2>📋 Konfirmo Rezervimin</h2>

        <?php if (!empty($success)): ?>
            <div class="alert-success">✅ <?= htmlspecialchars($success) ?></div>
            <?php if (!empty($error)): ?>
                <div class="alert-error">Gabim emaili: <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <a href="profili.php" class="konfirmo-profile-link">
                👤 Shiko Rezervimet e Mia
            </a>

        <?php else: ?>

            <?php if (!empty($error)): ?>
                <div class="alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <table class="konfirmo-table">
                <tr>
                    <td>🚗 Vetura</td>
                    <td>
                        <strong><?= htmlspecialchars($makina_emri ?: "—") ?></strong>
                        <?php if ($vetura_row): ?>
                            <br><small class="vetura-category">
                                <?= htmlspecialchars($vetura_row['kategoria']) ?>
                            </small>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>📍 Pranim</td>
                    <td>
                        <?= htmlspecialchars($lok_pranim) ?>
                        <br><small class="konfirmo-date"><?= htmlspecialchars($dat_pranim) ?> — <?= htmlspecialchars($ora_pranim) ?></small>
                    </td>
                </tr>
                <tr>
                    <td>📍 Dorëzim</td>
                    <td>
                        <?= htmlspecialchars($lok_dorzim) ?>
                        <br><small class="konfirmo-date"><?= htmlspecialchars($dat_dorzim) ?> — <?= htmlspecialchars($ora_dorzim) ?></small>
                    </td>
                </tr>
                <tr>
                    <td>📅 Ditë</td>
                    <td><strong><?= $ditet ?> ditë</strong></td>
                </tr>
                <tr>
                    <td>💶 Çmimi/ditë</td>
                    <td><?= number_format($makina_cmimi, 0) ?>€</td>
                </tr>
                <tr class="cmimi-row">
                    <td>💰 Totali</td>
                    <td>
                        <?= number_format($cmimi_total, 0, ',', '.') ?>€

                        <div class="currency-badges">
                            <?php if ($cmimi_usd): ?>
                                <div class="currency-badge">🇺🇸 USD <span>$<?= number_format($cmimi_usd, 0, ',', '.') ?></span></div>
                            <?php else: ?>
                                <div class="currency-badge" id="usd-badge">🇺🇸 USD <span id="usd-val"><span class="loader"></span></span></div>
                            <?php endif; ?>
                            <?php if ($cmimi_gbp): ?>
                                <div class="currency-badge">🇬🇧 GBP <span>£<?= number_format($cmimi_gbp, 0, ',', '.') ?></span></div>
                            <?php else: ?>
                                <div class="currency-badge" id="gbp-badge">🇬🇧 GBP <span id="gbp-val"><span class="loader"></span></span></div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            </table>

            <p class="konfirmo-note">
                * Kurset e këmbimit nga exchangerate-api.com · Çmimet janë indikative.
            </p>
            <p class="konfirmo-email-note">
                📧 Email konfirmimi do të dërgohet tek
                <strong><?= htmlspecialchars($_SESSION["user"]["email"] ?? "") ?></strong>
            </p>

            <form method="POST" id="form-konfirmo">
                <?= csrf_field() ?>
                <button name="konfirmo" type="submit" class="btn-konfirmo" id="btn-konfirmo">
                    ✅ Konfirmo Rezervimin
                </button>
            </form>

            <a href="Rezervo.php" class="konfirmo-back-link">
                ← Kthehu te veturat
            </a>

        <?php endif; ?>
    </div>
</main>

<script src="assets/KonfirmoRezervimin.js"></script>

<?php include "includes/footer.php"; ?>
