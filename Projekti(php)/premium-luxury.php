<?php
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
        $redirect = 'premium-luxury.php';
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
$kaOferteAktive = $ofertaKategoria === "PREMIUM-LUXURY" && $ofertaDitet > 0 && $ofertaCmimiTotal > 0;

$veturaDbIds = [
    "gt63p" => 6,
    "gt63f1" => 7,
    "rs6perf" => 8,
    "rs6btm" => 9
];

require_once "classes/VeturePremiumLuxury.php";

$vetura_premium = [
    new VeturePremiumLuxury("Mercedes-Benz", "AMG GT 63 S E Performance (Premium)", "620 kW (843 hp)", "Hibrid", 399, "06/2022"),
    new VeturePremiumLuxury("Mercedes-Benz", "AMG GT 63 S E Performance (F1 Edition)", "620 kW (843 hp)", "Hibrid", 399, "09/2023"),
    new VeturePremiumLuxury("Audi", "RS6 Avant Performance", "463 kW (630 hp)", "Benzin", 399, "11/2023"),
    new VeturePremiumLuxury("Audi", "RS6 Avant BTM Turbo", "618 kW (840 hp)", "Benzin", 399, "01/2020"),
];

$car_ids    = ["gt63p", "gt63f1", "rs6perf", "rs6btm"];
$car_brands = ["mercedes", "mercedes", "audi", "audi"];
$car_photos = [
    ["Photos/GT63 SE PREMI.png", "Photos/GT63 SE PREMI (2).png", "Photos/GT63 SE PREMI (3).png", "Photos/GT63 SE PREMI (4).png", "Photos/GT63 SE PREMI (5).png", "Photos/GT63 SE PREMI (6).png"],
    ["Photos/GT63 SE F1.png", "Photos/GT63 SE F1 (2).png", "Photos/GT63 SE F1 (3).png", "Photos/GT63 SE F1 (4).png", "Photos/GT63 SE F1 (5).png", "Photos/GT63 SE F1 (6).png"],
    ["Photos/RS6 GREY.png", "Photos/RS6 GREY (2).png", "Photos/RS6 GREY (3).png", "Photos/RS6 GREY (4).png", "Photos/RS6 GREY (5).png", "Photos/RS6 GREY (6).png"],
    ["Photos/RS6 MATT.jpg", "Photos/RS6 MATT (2).jpg", "Photos/RS6 MATT (3).jpg", "Photos/RS6 MATT (4).jpg", "Photos/RS6 MATT (5).jpg", "Photos/RS6 MATT (6).jpg"],
];

$vetura_data = [];
foreach ($vetura_premium as $i => $vetura) {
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
        $dateA = $vitA[1] . $vitA[0];
        $dateB = $vitB[1] . $vitB[0];
        return strcmp($dateA, $dateB);
    });
} elseif ($sort === 'viti_desc') {
    usort($vetura_data, function ($a, $b) {
        $vitA = explode("/", $a['obj']->getModeliViti());
        $vitB = explode("/", $b['obj']->getModeliViti());
        $dateA = $vitA[1] . $vitA[0];
        $dateB = $vitB[1] . $vitB[0];
        return strcmp($dateB, $dateA);
    });
}
?>
<?php include "includes/header.php"; ?>

<main>
    <section class="cars-section">
        <h2 class="section-title">ZGJIDHNI VETURËN TUAJ</h2>

        <section class="brand-logos">
            <img class="brand-logo" src="Logo/audilogo.png" data-brand="audi">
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
            <a href="premium-luxury.php" style="padding:8px 14px; background:rgba(255,255,255,0.08); color:#ff6b6b; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">✕ Reset</a>
        </div><?php if (!empty($makinaFundit)): ?>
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
                    $linkRezervo = "premium-luxury.php?ruaj_makinen=1&makina=" . $emriMakines . "&kategoria=" . $kategoriaMakines . "&cmimi=" . $cmimiMakines . "&vetura_id=" . $veturaId . $ofertaQuery . "&redirect=" . $redirectPasMakines;
                    $tekstiButonit = "Rezervo Tani";
                } else {
                    $linkRezervo = "premium-luxury.php?ruaj_makinen=1&makina=" . $emriMakines . "&kategoria=" . $kategoriaMakines . "&cmimi=" . $cmimiMakines . "&vetura_id=" . $veturaId . $ofertaQuery . "&redirect=Kyqu.php";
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
