<?php
require_once __DIR__ . "/includes/auth.php";
requireLogin();

$user = currentUser();

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

require_once "db.php";

$user = $_SESSION["user"];
$rezervimet = [];
$rezervimetError = "";

try {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT
            r.*,
            v.marka,
            v.modeli,
            v.kategoria,
            v.foto_kryesore
        FROM rezervimet r
        LEFT JOIN veturat v ON v.id = r.vetura_id
        WHERE r.user_id = ?
        ORDER BY r.data_pranimit DESC
    ");
    $stmt->execute([$user["id"]]);
    $rezervimet = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $rezervimetError = "Rezervimet nuk jane ende te lidhura me databazen.";
}
?>

<?php include "includes/header.php"; ?>

<main class="profile-container">

    <section class="profile-header">

        <div class="profile-image">
            <?php echo strtoupper(substr($user["emri"], 0, 1)); ?>
        </div>

        <div class="profile-info">

            <h1>
                <?php echo htmlspecialchars($user["emri"] . " " . $user["mbiemri"], ENT_QUOTES, "UTF-8"); ?>
            </h1>

            <p>
                <?php echo htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8"); ?>
            </p>

            <span class="role">
                <?php echo strtoupper(htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8")); ?>
            </span>

        </div>

    </section>

    <div class="profile-grid">

        <section class="card">

            <h2>Te dhenat personale</h2>

            <div class="info">
                <label>Emri</label>
                <span><?php echo htmlspecialchars($user["emri"], ENT_QUOTES, "UTF-8"); ?></span>
            </div>

            <div class="info">
                <label>Mbiemri</label>
                <span><?php echo htmlspecialchars($user["mbiemri"], ENT_QUOTES, "UTF-8"); ?></span>
            </div>

            <div class="info">
                <label>Email</label>
                <span><?php echo htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8"); ?></span>
            </div>

        </section>

        <section class="card">

            <h2>Te dhenat e kontaktit</h2>

            <div class="info">
                <label>Numri i telefonit</label>
                <span><?php echo htmlspecialchars($user["telefoni"] ?? "Nuk eshte shtuar", ENT_QUOTES, "UTF-8"); ?></span>
            </div>

            <div class="info">
                <label>Qyteti</label>
                <span><?php echo htmlspecialchars($user["qyteti"] ?? "Nuk eshte shtuar", ENT_QUOTES, "UTF-8"); ?></span>
            </div>

            <div class="info">
                <label>Statusi i llogarise</label>
                <span>Aktive</span>
            </div>

                <a href="Rezervo.php" class="btn btn-primary">
                    Rezervo Veturë
                </a>

                <?php if (($user["role"] ?? "") === "admin"): ?>
                    <a href="admin-dashboard.php"
                        class="btn btn-secondary">
                        Admin Panel
                    </a>
                <?php endif; ?>

        </section>

    </div>

    <section class="card profile-reservations">

        <h2>Rezervimet e mia</h2>

        <?php if ($rezervimetError): ?>
            <p><?php echo htmlspecialchars($rezervimetError, ENT_QUOTES, "UTF-8"); ?></p>
        <?php elseif (empty($rezervimet)): ?>
            <p>Nuk keni asnje rezervim ende.</p>
        <?php else: ?>

            <?php foreach ($rezervimet as $r): ?>

                <div class="reservation-item">
                    <div>
                        <h3>
                            <?php echo htmlspecialchars(trim(($r["marka"] ?? "") . " " . ($r["modeli"] ?? "")) ?: "Vetura", ENT_QUOTES, "UTF-8"); ?>
                        </h3>
                        <p><?php echo htmlspecialchars($r["kategoria"] ?? "N/A", ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

                    <div class="reservation-details">
                        <span><strong>Pranimi:</strong> <?php echo htmlspecialchars($r["lokacioni_pranimit"] ?? "N/A", ENT_QUOTES, "UTF-8"); ?></span>
                        <span><strong>Dorezimi:</strong> <?php echo htmlspecialchars($r["lokacioni_dorezimit"] ?? "N/A", ENT_QUOTES, "UTF-8"); ?></span>
                        <span><strong>Data pranimit:</strong> <?php echo htmlspecialchars($r["data_pranimit"] ?? "N/A", ENT_QUOTES, "UTF-8"); ?></span>
                        <span><strong>Data dorezimit:</strong> <?php echo htmlspecialchars($r["data_dorezimit"] ?? "N/A", ENT_QUOTES, "UTF-8"); ?></span>
                        <span><strong>Ditet:</strong> <?php echo htmlspecialchars($r["ditet"] ?? "N/A", ENT_QUOTES, "UTF-8"); ?></span>
                        <span><strong>Cmimi total:</strong> <?php echo htmlspecialchars($r["cmimi_total"] ?? "0", ENT_QUOTES, "UTF-8"); ?> EUR</span>
                    </div>

                    <?php $status = strtolower($r["statusi"] ?? "pending"); ?>
                    <span class="reservation-status status-<?php echo htmlspecialchars($status, ENT_QUOTES, "UTF-8"); ?>">
                        <?php echo htmlspecialchars($r["statusi"] ?? "pending", ENT_QUOTES, "UTF-8"); ?>
                    </span>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <div class="actions">

        <a href="index.php" class="btn btn-primary">
            Kthehu ne Balline
        </a>

        <a href="includes/logout.php" class="btn btn-danger">
            Dil nga llogaria
        </a>

    </div>

</main>

<?php include "includes/footer.php"; ?>
