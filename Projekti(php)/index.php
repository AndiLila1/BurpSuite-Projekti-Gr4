<?php
require_once __DIR__ . "/includes/security.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Europe/Tirane');

$gabimi = "";

function diteNgaPeriudha($periudha)
{
    if (!preg_match('/(\d+)/', $periudha, $match)) {
        return 0;
    }

    $numri = (int)$match[1];
    $lower = strtolower($periudha);

    if (strpos($lower, 'jav') !== false) {
        return $numri * 7;
    }

    if (strpos($lower, 'muaj') !== false) {
        return $numri * 30;
    }

    return $numri;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lokacioniPranimit = $_POST["lokacioni_pranimit"] ?? "";
    $lokacioniDorezimit = $_POST["lokacioni_dorezimit"] ?? "";
    $dataPranimit = $_POST["data_pranimit"] ?? "";
    $oraPranimit = $_POST["ora_pranimit"] ?? "";
    $dataDorezimit = $_POST["data_dorezimit"] ?? "";
    $oraDorezimit = $_POST["ora_dorezimit"] ?? "";

    if (
        empty($lokacioniPranimit) ||
        empty($lokacioniDorezimit) ||
        empty($dataPranimit) ||
        empty($oraPranimit) ||
        empty($dataDorezimit) ||
        empty($oraDorezimit)
    ) {
        $gabimi = "Ju lutem plotësoni të gjitha fushat.";
    } else {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataPranimit)) {
            $gabimi = "Formati i datës së pranimit është i gabuar.";
        } elseif (!preg_match('/^\d{2}:\d{2}$/', $oraPranimit)) {
            $gabimi = "Formati i orës së pranimit është i gabuar.";
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataDorezimit)) {
            $gabimi = "Formati i datës së dorëzimit është i gabuar.";
        } elseif (!preg_match('/^\d{2}:\d{2}$/', $oraDorezimit)) {
            $gabimi = "Formati i orës së dorëzimit është i gabuar.";
        } else {
            $pranimiDateTime = strtotime($dataPranimit . ' ' . $oraPranimit);
            $dorezimiDateTime = strtotime($dataDorezimit . ' ' . $oraDorezimit);
            $taniDateTime = time();

            if ($pranimiDateTime < $taniDateTime) {
                $gabimi = "Data dhe ora e pranimit nuk mund të jenë në të kaluarën.";
            } elseif ($dorezimiDateTime <= $pranimiDateTime) {
                $gabimi = "Data dhe ora e dorëzimit duhet të jenë pas pranimit.";
            } elseif (($dorezimiDateTime - $pranimiDateTime) < 86400) {
                $gabimi = "Rezervimi duhet të zgjasë së paku 24 orë.";
            } elseif (!empty($_SESSION["pending_konfirmo_rezervimin"]) && !empty($_COOKIE["oferta_ditet"]) && (new DateTime($dataPranimit . " " . $oraPranimit))->diff(new DateTime($dataDorezimit . " " . $oraDorezimit))->days !== (int)$_COOKIE["oferta_ditet"]) {
                $ditetOferta = (int)$_COOKIE["oferta_ditet"];
                $ditetZgjedhura = (new DateTime($dataPranimit . " " . $oraPranimit))
                    ->diff(new DateTime($dataDorezimit . " " . $oraDorezimit))
                    ->days;

                if ($ditetZgjedhura !== $ditetOferta) {
                    $gabimi = "Kjo ofertë vlen vetëm për " . $ditetOferta . " ditë.";
                }
            } else {
                setcookie("lokacioni_fundit_pranim", $lokacioniPranimit, time() + (86400 * 30), "/");
                setcookie("lokacioni_fundit_dorzim", $lokacioniDorezimit, time() + (86400 * 30), "/");
                setcookie("data_fundit_pranim", $dataPranimit, time() + (86400 * 30), "/");
                setcookie("ora_fundit_pranim", $oraPranimit, time() + (86400 * 30), "/");
                setcookie("data_fundit_dorzim", $dataDorezimit, time() + (86400 * 30), "/");
                setcookie("ora_fundit_dorzim", $oraDorezimit, time() + (86400 * 30), "/");

                $_SESSION["lokacioni_pranimit"] = $lokacioniPranimit;
                $_SESSION["lokacioni_dorezimit"] = $lokacioniDorezimit;
                $_SESSION["data_pranimit"] = $dataPranimit;
                $_SESSION["ora_pranimit"] = $oraPranimit;
                $_SESSION["data_dorezimit"] = $dataDorezimit;
                $_SESSION["ora_dorezimit"] = $oraDorezimit;

                if (!empty($_SESSION["pending_konfirmo_rezervimin"]) && !empty($_COOKIE["makina_fundit"])) {
                    unset($_SESSION["pending_konfirmo_rezervimin"]);
                    header("Location: KonfirmoRezervimin.php");
                    exit();
                }

                header("Location: Rezervo.php");
                exit();
            }
        }
    }
}

function llogaritCmimin($cmimi_ditor, $ditet)
{
    return $cmimi_ditor * $ditet;
}

function formatoCmimin($cmimi)
{
    return number_format($cmimi, 0, ',', '.') . '€';
}

$kategorite = [
    "LUXURY" => [
        "vetura" => ["Porsche Cayenne", "Audi S8", "BMW M760", "Mercedes S63", "Mercedes G63"],
        "cmimi_ditor" => 249,
        "plani" => [
            "3 Ditë"  => 499,
            "1 Javë"  => 799,
            "2 Javë"  => 1599,
            "1 Muaj"  => 2799
        ]
    ],
    "PREMIUM-LUXURY" => [
        "vetura" => ["AMG GT63", "AMG GT63 F1", "RS6 Performance", "RS6 BTM Turbo"],
        "cmimi_ditor" => 399,
        "plani" => [
            "3 Ditë"  => 799,
            "1 Javë"  => 1299,
            "2 Javë"  => 2299,
            "1 Muaj"  => 4499
        ]
    ],
    "ULTRA-LUXURY" => [
        "vetura" => ["Rolls-Royce Ghost", "Lamborghini Revuelto", "Ferrari SF90"],
        "cmimi_ditor" => 1499,
        "plani" => [
            "3 Ditë"  => 2999,
            "1 Javë"  => 4999,
            "2 Javë"  => 7999,
            "1 Muaj"  => 14999
        ]
    ]
];

$cmimet_ditore = [249, 1499, 399];
sort($cmimet_ditore);

$kategorite_cmime = [
    "LUXURY"         => 249,
    "PREMIUM-LUXURY" => 399,
    "ULTRA-LUXURY"   => 1499
];
asort($kategorite_cmime);

$lokacionet = [
    'Prishtina International Airport "Adem Jashari" (PRN)',
    'Skopje International Airport (SKP)',
    'Tirana International Airport "Nënë Tereza" (TIA)'
];

$dataSot = date("Y-m-d");
$oraTani = date("H:i");

$lokacioniFundit_pranim = $_COOKIE["lokacioni_fundit_pranim"] ?? "";
$lokacioniFundit_dorzim = $_COOKIE["lokacioni_fundit_dorzim"] ?? "";
$dataFundit_pranim = $_COOKIE["data_fundit_pranim"] ?? "";
$oraFundit_pranim = $_COOKIE["ora_fundit_pranim"] ?? "";
$dataFundit_dorzim = $_COOKIE["data_fundit_dorzim"] ?? "";
$oraFundit_dorzim = $_COOKIE["ora_fundit_dorzim"] ?? "";
$kategoriFundit = $_COOKIE["kategori_fundit"] ?? "";
$cmimiFundit = $_COOKIE["cmimi_fundit"] ?? "";
$periudhaFundit = $_COOKIE["periudha_fundit"] ?? "";

?>

<?php include "includes/header.php"; ?>

<main>

    <div class="korniza">
        <div class="brenda">
            <div class="form-wrapper">

                <h1>Rezervo Veturën</h1>
                <h3>Plotëso të dhënat e nevojshme</h3>

                <?php if (!empty($lokacioniFundit_pranim) && $_SERVER["REQUEST_METHOD"] !== "POST"): ?>
                    <p style="color: #CBA046; font-size: 13px; margin-bottom: 5px;">
                        📍 Rezervimi i fundit:<br>
                        Pranim: <?= $lokacioniFundit_pranim ?> — <?= $dataFundit_pranim ?> <?= $oraFundit_pranim ?><br>
                        Dorëzim: <?= $lokacioniFundit_dorzim ?> — <?= $dataFundit_dorzim ?> <?= $oraFundit_dorzim ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($gabimi)) { ?>
                    <p style="color: #ff6b6b; font-weight: 600;"><?php echo $gabimi; ?></p>
                <?php } ?>



                <form class="forma" method="post" action="index.php">

                    <div class="item">
                        <label>Lokacioni i pranimit</label>
                        <select name="lokacioni_pranimit">
                            <option value="">Zgjedh lokacionin</option>
                            <?php foreach ($lokacionet as $lokacioni) { ?>
                                <option value="<?php echo $lokacioni; ?>"
                                    <?php if ($lokacioni === ($_POST['lokacioni_pranimit'] ?? '')) echo "selected"; ?>>
                                    <?php echo $lokacioni; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="item">
                        <label>Lokacioni i dorëzimit</label>
                        <select name="lokacioni_dorezimit">
                            <option value="">Zgjedh lokacionin</option>
                            <?php foreach ($lokacionet as $lokacioni) { ?>
                                <option value="<?php echo $lokacioni; ?>"
                                    <?php if ($lokacioni === ($_POST['lokacioni_dorezimit'] ?? '')) echo "selected"; ?>>

                                    <?php echo $lokacioni; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="item">
                        <label>Data e pranimit</label>
                        <input type="date" name="data_pranimit"
                            min="<?php echo $dataSot; ?>"
                            value="<?php echo htmlspecialchars($_POST['data_pranimit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="item">
                        <label>Ora e pranimit</label>
                        <input type="time" name="ora_pranimit"
                            value="<?php echo htmlspecialchars($_POST['ora_pranimit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="item">
                        <label>Data e dorëzimit</label>
                        <input type="date" name="data_dorezimit"
                            min="<?php echo $dataSot; ?>"
                            value="<?php echo htmlspecialchars($_POST['data_dorezimit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="item">
                        <label>Ora e dorëzimit</label>
                        <input type="time" name="ora_dorezimit"
                            value="<?php echo htmlspecialchars($_POST['ora_dorezimit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <input type="hidden" id="data-sot" value="<?php echo $dataSot; ?>">
                    <input type="hidden" id="ora-tani" value="<?php echo $oraTani; ?>">

                    <button type="submit" class="button">Trego Veturat</button>

                </form>
            </div>
        </div>
    </div>

    <section class="category-offers">

        <h2>Ofertat sipas Kategorive</h2>

        <div class="categories-row">

            <?php
            $lidhjet = [
                "LUXURY"         => "luxury.php",
                "PREMIUM-LUXURY" => "premium-luxury.php",
                "ULTRA-LUXURY"   => "ultra-luxury.php"
            ];

            $klasat = [
                "LUXURY"         => "premium",
                "PREMIUM-LUXURY" => "luxury",
                "ULTRA-LUXURY"   => "ultra"
            ];

            foreach ($kategorite as $emri => $data):
                $klasa = $klasat[$emri];
                $lidhja = $lidhjet[$emri];
            ?>
                <div class="cat-box <?= $klasa ?>">
                    <h3><?= $emri ?></h3>
                    <p class="cars-list">
                        <?= implode(" • ", $data["vetura"]) ?>
                    </p>

                    <?php if (!empty($kategoriFundit) && urldecode($kategoriFundit) === $emri && $_SERVER["REQUEST_METHOD"] !== "POST"): ?>
                        <p style="color: #CBA046; font-size: 13px; margin: 0 0 10px 0; border: 1px solid #CBA046; padding: 6px 10px; border-radius: 6px;">
                            🕐 E fundit: <?= htmlspecialchars(urldecode($periudhaFundit)) ?> — <?= htmlspecialchars(urldecode($cmimiFundit)) ?>
                        </p>
                    <?php endif; ?>

                    <div class="plan-cards">
                        <?php foreach ($data["plani"] as $periudha => $cmimi): ?>
                            <div class="plan">
                                <h4><?= $periudha ?></h4>
                                <p class="price">nga <?= formatoCmimin($cmimi) ?></p>
                                <a href="<?= $lidhja ?>">
                                    <button class="reserve">Rezervo</button>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>

    </section>

    <script>
        document.querySelectorAll('.cat-box .reserve').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const plan = this.closest('.plan');
                const kategoria = this.closest('.cat-box').querySelector('h3').innerText;
                const periudha = plan.querySelector('h4').innerText;
                const cmimi = plan.querySelector('.price').innerText;
                const cmimiTotal = cmimi.replace(/[^\d]/g, '');
                let ditet = 0;

                if (periudha.toLowerCase().includes('jav')) {
                    ditet = (parseInt(periudha, 10) || 1) * 7;
                } else if (periudha.toLowerCase().includes('muaj')) {
                    ditet = (parseInt(periudha, 10) || 1) * 30;
                } else {
                    ditet = parseInt(periudha, 10) || 0;
                }

                document.cookie = "kategori_fundit=" + encodeURIComponent(kategoria) + "; max-age=" + (86400 * 30) + "; path=/";
                document.cookie = "periudha_fundit=" + encodeURIComponent(periudha) + "; max-age=" + (86400 * 30) + "; path=/";
                document.cookie = "cmimi_fundit=" + encodeURIComponent(cmimi) + "; max-age=" + (86400 * 30) + "; path=/";
                document.cookie = "oferta_ditet=" + encodeURIComponent(ditet) + "; max-age=" + (86400 * 30) + "; path=/";
                document.cookie = "oferta_cmimi_total=" + encodeURIComponent(cmimiTotal) + "; max-age=" + (86400 * 30) + "; path=/";
            });
        });
    </script>

</main>

<?php include "includes/footer.php"; ?>
<script src="assets/FaqjaKryesore.js"></script>
