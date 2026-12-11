<?php
require_once __DIR__ . "/includes/security.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    isset($_GET['ruaj_makinen']) &&
    isset($_GET['makina']) &&
    isset($_GET['kategoria']) &&
    isset($_GET['cmimi']) &&
    isset($_GET['redirect'])
) {
    $redirect = $_GET['redirect'];

    if ($redirect !== 'Kyqu.php' && $redirect !== 'KonfirmoRezervimin.php' && $redirect !== 'index.php') {
        $redirect = 'luxury.php';
    }

    setcookie("makina_fundit", $_GET['makina'], time() + (86400 * 30), "/");
    setcookie("makina_kategoria", $_GET['kategoria'], time() + (86400 * 30), "/");
    setcookie("makina_cmimi", $_GET['cmimi'], time() + (86400 * 30), "/");

    if (isset($_GET['vetura_id'])) {
        setcookie("makina_vetura_id", $_GET['vetura_id'], time() + (86400 * 30), "/");
    }

    if (isset($_GET['oferta']) && $_GET['oferta'] === '1') {
        setcookie("rezervim_me_oferte", "1", time() + (86400 * 30), "/");
        setcookie("oferta_ditet", $_GET['oferta_ditet'] ?? "", time() + (86400 * 30), "/");
        setcookie("oferta_cmimi_total", $_GET['oferta_cmimi'] ?? "", time() + (86400 * 30), "/");
        setcookie("oferta_periudha", $_GET['oferta_periudha'] ?? "", time() + (86400 * 30), "/");
    } else {
        setcookie("rezervim_me_oferte", "", time() - 3600, "/");
        setcookie("oferta_ditet", "", time() - 3600, "/");
        setcookie("oferta_cmimi_total", "", time() - 3600, "/");
        setcookie("oferta_periudha", "", time() - 3600, "/");
    }

    if (isset($_GET['oferta']) && $_GET['oferta'] === '1') {
        $_SESSION["pending_konfirmo_rezervimin"] = true;
        $redirect = 'index.php';
    } elseif ($redirect === 'KonfirmoRezervimin.php' && empty($_SESSION["lokacioni_pranimit"])) {
        $_SESSION["pending_konfirmo_rezervimin"] = true;
        $redirect = 'index.php';
    }

    header("Location: " . $redirect);
    exit();
}

$makinaFundit = $_COOKIE["makina_fundit"] ?? "";
$kategoriaFundit = $_COOKIE["makina_kategoria"] ?? "";
$cmimiFundit = $_COOKIE["makina_cmimi"] ?? "";
$ofertaKategoria = urldecode($_COOKIE["kategori_fundit"] ?? "");
$ofertaPeriudha = urldecode($_COOKIE["periudha_fundit"] ?? "");
$ofertaDitet = (int)($_COOKIE["oferta_ditet"] ?? 0);
$ofertaCmimiTotal = (int)($_COOKIE["oferta_cmimi_total"] ?? 0);
$kaOferteAktive = $ofertaKategoria === "LUXURY" && $ofertaDitet > 0 && $ofertaCmimiTotal > 0;

$veturaDbIds = [
    "cayenne" => 1,
    "s8" => 2,
    "m760e" => 3,
    "s63" => 4,
    "g63" => 5
];

require_once "classes/VetureLuxury.php";

$vetura_luxury = [
    new VetureLuxury("Porsche", "Cayenne Coupé S E-Hybrid", "382 kW (519 hp)", "Hibrid", 249, "01/2024"),
    new VetureLuxury("Audi", "S8 4.0 TFSI", "420 kW (571 hp)", "Benzin", 249, "02/2022"),
    new VetureLuxury("BMW", "M760e xDrive", "280 kW (381 hp)", "Hibrid", 249, "05/2024"),
    new VetureLuxury("Mercedes-Benz", "S 63 AMG E Performance BRABUS B930", "684 kW (930 hp)", "Hibrid", 249, "03/2024"),
    new VetureLuxury("Mercedes-Benz", "G 63 AMG Night Package", "430 kW (585 hp)", "Benzin", 249, "09/2023"),
];

$car_ids    = ["cayenne", "s8", "m760e", "s63", "g63"];
$car_brands = ["porsche", "audi", "bmw", "mercedes", "mercedes"];
$car_photos = [
    ["Photos/PORSCHE.png", "Photos/PORSCHE (2).png", "Photos/PORSCHE (3).png", "Photos/PORSCHE (4).png", "Photos/PORSCHE (5).png", "Photos/PORSCHE (6).png"],
    ["Photos/S8.png", "Photos/S8 (2).png", "Photos/S8 (3).png", "Photos/S8 (4).png", "Photos/S8 (5).png", "Photos/S8 (6).png"],
    ["Photos/BMW.png", "Photos/BMW (2).png", "Photos/BMW (3).png", "Photos/BMW (4).png", "Photos/BMW (5).png", "Photos/BMW (6).png"],
    ["Photos/S63 BRABUS.png", "Photos/S63 BRABUS (2).png", "Photos/S63 BRABUS (3).png", "Photos/S63 BRABUS (4).png", "Photos/S63 BRABUS (5).png", "Photos/S63 BRABUS (6).png"],
    ["Photos/G63 NIGHT.png", "Photos/G63 NIGHT (2).png", "Photos/G63 NIGHT (3).png", "Photos/G63 NIGHT (4).png", "Photos/G63 NIGHT (5).png", "Photos/G63 NIGHT (6).png"],
];

$vetura_data = [];
foreach ($vetura_luxury as $i => $vetura) {
    $vetura_data[] = [
        "id"     => $car_ids[$i],
        "brand"  => $car_brands[$i],
        "photos" => $car_photos[$i],
        "obj"    => $vetura
    ];
}

$sort = $_GET['sort'] ?? '';

if ($sort === 'cmimi_asc') {
    usort($vetura_data, function ($a, $b) {
        return $a['obj']->getCmimi() - $b['obj']->getCmimi();
    });
} elseif ($sort === 'cmimi_desc') {
    usort($vetura_data, function ($a, $b) {
        return $b['obj']->getCmimi() - $a['obj']->getCmimi();
    });
} elseif ($sort === 'fuqia_asc') {
    usort($vetura_data, function ($a, $b) {
        return intval($a['obj']->getFuqia()) - intval($b['obj']->getFuqia());
    });
} elseif ($sort === 'fuqia_desc') {
    usort($vetura_data, function ($a, $b) {
        return intval($b['obj']->getFuqia()) - intval($a['obj']->getFuqia());
    });
} elseif ($sort === 'viti_asc') {
    usort($vetura_data, function ($a, $b) {
        $vitA = explode("/", $a['obj']->getModeliViti());
        $vitB = explode("/", $b['obj']->getModeliViti());
        return strcmp($vitA[1] . $vitA[0], $vitB[1] . $vitB[0]);
    });
} elseif ($sort === 'viti_desc') {
    usort($vetura_data, function ($a, $b) {
        $vitA = explode("/", $a['obj']->getModeliViti());
        $vitB = explode("/", $b['obj']->getModeliViti());
        return strcmp($vitB[1] . $vitB[0], $vitA[1] . $vitA[0]);
    });
}
?>

<?php include "includes/header.php"; ?>

<main>
    <section class="cars-section">
        <h2 class="section-title">ZGJIDHNI VETURËN TUAJ</h2>

        <section class="brand-logos">
            <img class="brand-logo" src="Logo/porschelogo.png" data-brand="porsche">
            <img class="brand-logo" src="Logo/audilogo.png" data-brand="audi">
            <img class="brand-logo" src="Logo/bmwlogo.png" data-brand="bmw">
            <img class="brand-logo" src="Logo/mercedeslogo.png" data-brand="mercedes">
        </section>

        <div style="width:95%; margin: 20px auto; display:flex; gap:10px; flex-wrap:wrap; align-items:center; justify-content:center;">
            <span style="color:#CBA046; font-weight:600;">Sortim:</span>
            <a href="?sort=cmimi_asc" style="padding:8px 14px; background:<?= $sort === 'cmimi_asc' ? '#CBA046' : 'rgba(255,255,255,0.08)' ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">💰 Çmimi ↑</a>
            <a href="?sort=cmimi_desc" style="padding:8px 14px; background:<?= $sort === 'cmimi_desc' ? '#CBA046' : 'rgba(255,255,255,0.08)' ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">💰 Çmimi ↓</a>
            <a href="?sort=fuqia_asc" style="padding:8px 14px; background:<?= $sort === 'fuqia_asc' ? '#CBA046' : 'rgba(255,255,255,0.08)' ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">⚡ Fuqia ↑</a>
            <a href="?sort=fuqia_desc" style="padding:8px 14px; background:<?= $sort === 'fuqia_desc' ? '#CBA046' : 'rgba(255,255,255,0.08)' ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">⚡ Fuqia ↓</a>
            <a href="?sort=viti_asc" style="padding:8px 14px; background:<?= $sort === 'viti_asc' ? '#CBA046' : 'rgba(255,255,255,0.08)' ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">📅 Viti ↑</a>
            <a href="?sort=viti_desc" style="padding:8px 14px; background:<?= $sort === 'viti_desc' ? '#CBA046' : 'rgba(255,255,255,0.08)' ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">📅 Viti ↓</a>
            <a href="luxury.php" style="padding:8px 14px; background:rgba(255,255,255,0.08); color:#ff6b6b; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">✕ Reset</a>
        </div>

        <?php if (!empty($makinaFundit)): ?>
            <p style="width:fit-content; max-width:95%; margin:15px auto; color:#CBA046; font-size:13px; border:1px solid #CBA046; padding:8px 14px; border-radius:6px; text-align:center;">
                Makina e fundit e klikuar për rezervim: <?= htmlspecialchars($makinaFundit) ?> —
                <?= htmlspecialchars($kategoriaFundit) ?> —
                <?= htmlspecialchars($cmimiFundit) ?>€/ditë
            </p>
        <?php endif; ?>

        <div class="page-wrap">
            <?php foreach ($vetura_data as $vetura):
                $id     = $vetura["id"];
                $brand  = $vetura["brand"];
                $photos = $vetura["photos"];
                $obj    = $vetura["obj"];

                $emriMakines = urlencode($obj->getMarka() . ' ' . $obj->getModeli());
                $kategoriaMakines = urlencode($obj->getKategoria());
                $cmimiMakines = urlencode($obj->getCmimi());

                $veturaId = $veturaDbIds[$id] ?? "";
                $ofertaQuery = $kaOferteAktive
                    ? "&oferta=1&oferta_ditet=" . $ofertaDitet . "&oferta_cmimi=" . $ofertaCmimiTotal . "&oferta_periudha=" . urlencode($ofertaPeriudha)
                    : "";

                if (isset($_SESSION['user'])) {
                    $redirectPasMakines = $kaOferteAktive ? "index.php" : "KonfirmoRezervimin.php";
                    $linkRezervo = "luxury.php?ruaj_makinen=1&makina=" . $emriMakines . "&kategoria=" . $kategoriaMakines . "&cmimi=" . $cmimiMakines . "&vetura_id=" . $veturaId . $ofertaQuery . "&redirect=" . $redirectPasMakines;
                    $tekstiButonit = "Rezervo Tani";
                } else {
                    $linkRezervo = "luxury.php?ruaj_makinen=1&makina=" . $emriMakines . "&kategoria=" . $kategoriaMakines . "&cmimi=" . $cmimiMakines . "&vetura_id=" . $veturaId . $ofertaQuery . "&redirect=Kyqu.php";
                    $tekstiButonit = "Kyçu për të rezervuar";
                }
            ?>
                <div class="car-gallery-container" id="car-<?= $id ?>" data-brand="<?= $brand ?>">
                    <div class="car-gallery">
                        <img id="mainPhoto-<?= $id ?>" src="<?= $photos[0] ?>" alt="<?= $obj->getModeli() ?>">
                        <button class="arrow left" onclick="prevPhoto('<?= $id ?>')">&#10094;</button>
                        <button class="arrow right" onclick="nextPhoto('<?= $id ?>')">&#10095;</button>
                        <div class="thumbs" id="thumbs-<?= $id ?>">
                            <?php foreach ($photos as $j => $foto): ?>
                                <img src="<?= $foto ?>" onclick="jumpPhoto('<?= $id ?>',<?= $j ?>)">
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="car-info">
                        <h2><?= $obj->getMarka() ?> <?= $obj->getModeli() ?></h2>
                        <div class="type"><?= $obj->getKategoria() ?></div>
                        <div class="specs">
                            <div class="spec">Fuqia: <?= $obj->getFuqia() ?></div>
                            <div class="spec">Karburanti: <?= $obj->getKarburanti() ?></div>
                            <div class="spec">Automatik</div>
                        </div>
                        <div class="price"><?= $obj->getCmimi() ?>€ <span class="meta">/ dita</span></div>
                        <div class="meta">Modeli: <?= $obj->getModeliViti() ?></div>
                        <a href="<?= $linkRezervo ?>">
                            <button class="reserve"><?= $tekstiButonit ?></button>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<script src="assets/Rezervo.js"></script>
<?php include "includes/footer.php"; ?>
