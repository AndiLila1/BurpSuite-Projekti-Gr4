<?php
require_once "db.php";

if (session_status() === PHP_SESSION_NONE) session_start();


$sort  = $_GET['sort']   ?? '';
$brand = $_GET['brand']  ?? '';
$kat   = $_GET['kat']    ?? '';

$orderBy = match ($sort) {
    'cmimi_asc'  => 'v.cmimi_ditor ASC',
    'cmimi_desc' => 'v.cmimi_ditor DESC',
    'viti_asc'   => 'v.modeli_viti ASC',
    'viti_desc'  => 'v.modeli_viti DESC',
    default      => 'v.id ASC'
};

$where  = ["v.disponueshme = 1"];
$params = [];

if (!empty($kat)) {
    $where[]  = "v.kategoria = ?";
    $params[] = $kat;
}
if (!empty($brand)) {
    $where[]  = "LOWER(v.marka) = ?";
    $params[] = strtolower($brand);
}

$whereSql = implode(" AND ", $where);

try {
    $db   = getDB();
    $stmt = $db->prepare("
        SELECT * FROM veturat v
        WHERE $whereSql
        ORDER BY $orderBy
    ");
    $stmt->execute($params);
    $veturat = $stmt->fetchAll();
} catch (PDOException $e) {
    $veturat = [];
}


$fotoMap = [
    1  => ["Photos/PORSCHE.png", "Photos/PORSCHE (2).png", "Photos/PORSCHE (3).png", "Photos/PORSCHE (4).png", "Photos/PORSCHE (5).png", "Photos/PORSCHE (6).png"],
    2  => ["Photos/S8.png", "Photos/S8 (2).png", "Photos/S8 (3).png", "Photos/S8 (4).png", "Photos/S8 (5).png", "Photos/S8 (6).png"],
    3  => ["Photos/BMW.png", "Photos/BMW (2).png", "Photos/BMW (3).png", "Photos/BMW (4).png", "Photos/BMW (5).png", "Photos/BMW (6).png"],
    4  => ["Photos/S63 BRABUS.png", "Photos/S63 BRABUS (2).png", "Photos/S63 BRABUS (3).png", "Photos/S63 BRABUS (4).png", "Photos/S63 BRABUS (5).png", "Photos/S63 BRABUS (6).png"],
    5  => ["Photos/G63 NIGHT.png", "Photos/G63 NIGHT (2).png", "Photos/G63 NIGHT (3).png", "Photos/G63 NIGHT (4).png", "Photos/G63 NIGHT (5).png", "Photos/G63 NIGHT (6).png"],
    6  => ["Photos/GT63 SE PREMI.png", "Photos/GT63 SE PREMI (2).png", "Photos/GT63 SE PREMI (3).png", "Photos/GT63 SE PREMI (4).png", "Photos/GT63 SE PREMI (5).png", "Photos/GT63 SE PREMI (6).png"],
    7  => ["Photos/GT63 SE F1.png", "Photos/GT63 SE F1 (2).png", "Photos/GT63 SE F1 (3).png", "Photos/GT63 SE F1 (4).png", "Photos/GT63 SE F1 (5).png", "Photos/GT63 SE F1 (6).png"],
    8  => ["Photos/RS6 GREY.png", "Photos/RS6 GREY (2).png", "Photos/RS6 GREY (3).png", "Photos/RS6 GREY (4).png", "Photos/RS6 GREY (5).png", "Photos/RS6 GREY (6).png"],
    9  => ["Photos/RS6 MATT.jpg", "Photos/RS6 MATT (2).jpg", "Photos/RS6 MATT (3).jpg", "Photos/RS6 MATT (4).jpg", "Photos/RS6 MATT (5).jpg", "Photos/RS6 MATT (6).jpg"],
    10 => ["Photos/RR GHOST.png", "Photos/RR GHOST (2).png", "Photos/RR GHOST (3).png", "Photos/RR GHOST (4).png", "Photos/RR GHOST (5).png", "Photos/RR GHOST (6).png"],
    11 => ["Photos/LAMBO.png", "Photos/LAMBO (2).png", "Photos/LAMBO (3).png", "Photos/LAMBO (4).png", "Photos/LAMBO (5).png", "Photos/LAMBO (6).png"],
    12 => ["Photos/FERRARI.png", "Photos/FERRARI (2).png", "Photos/FERRARI (3).png", "Photos/FERRARI (4).png", "Photos/FERRARI (5).png", "Photos/FERRARI (6).png"],
];

$brandMap = [
    'porsche'     => 'Logo/porschelogo.png',
    'audi'        => 'Logo/audilogo.png',
    'bmw'         => 'Logo/bmwlogo.png',
    'mercedes-benz' => 'Logo/mercedeslogo.png',
    'rolls-royce' => 'Logo/RRlogo.png',
    'lamborghini' => 'Logo/lambologo.png',
    'ferrari'     => 'Logo/ferrarilogo.png',
];


$brands = [];
if (isset($db)) {
    try {
        $stmtB  = $db->query("SELECT DISTINCT LOWER(marka) as marka FROM veturat WHERE disponueshme=1");
        $brands = $stmtB->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        $brands = [];
    }
}
$photosData = !empty($veturat) ? array_combine(
    array_map(fn($v) => 'car' . $v['id'], $veturat),
    array_map(fn($v) => $fotoMap[$v['id']] ?? [$v['foto_kryesore'] ?? ''], $veturat)
) : [];
?>
<?php include "includes/header.php"; ?>

<main>
    <section class="cars-section">
        <h2 class="section-title">ZGJIDHNI VETURËN TUAJ</h2>


        <section class="brand-logos">
            <?php foreach ($brands as $b):
                $logo = $brandMap[$b] ?? null;
                if (!$logo) continue;
            ?>
                <img class="brand-logo <?= strtolower($brand) === $b ? 'brand-active' : '' ?>"
                    src="<?= $logo ?>"
                    data-brand="<?= htmlspecialchars($b) ?>"
                    title="<?= htmlspecialchars(ucfirst($b)) ?>"
                    onclick="filterBrand('<?= htmlspecialchars($b) ?>')">
            <?php endforeach; ?>
        </section>


        <div style="width:95%; margin:20px auto; display:flex; gap:10px; flex-wrap:wrap; align-items:center; justify-content:center;">

            <span style="color:#CBA046; font-weight:600;">Kategoria:</span>
            <?php foreach (['LUXURY', 'PREMIUM-LUXURY', 'ULTRA-LUXURY'] as $k):
                $active = $kat === $k ? '#CBA046' : 'rgba(255,255,255,0.08)';
            ?>
                <a href="?kat=<?= urlencode($k) ?>&sort=<?= htmlspecialchars(urlencode($sort), ENT_QUOTES, 'UTF-8') ?>"
                    style="padding:8px 14px; background:<?= $active ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15); font-size:13px;">
                    <?= $k ?>
                </a>
            <?php endforeach; ?>

            <span style="color:#CBA046; font-weight:600; margin-left:10px;">Sortim:</span>
            <?php
            $sorts = [
                'cmimi_asc'  => '💰 Çmimi ↑',
                'cmimi_desc' => '💰 Çmimi ↓',
                'viti_asc'   => '📅 Viti ↑',
                'viti_desc'  => '📅 Viti ↓',
            ];
            foreach ($sorts as $val => $label):
                $active = $sort === $val ? '#CBA046' : 'rgba(255,255,255,0.08)';
            ?>
                <a href="?sort=<?= urlencode($val) ?>&kat=<?= htmlspecialchars(urlencode($kat), ENT_QUOTES, 'UTF-8') ?>"
                    style="padding:8px 14px; background:<?= $active ?>; color:white; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>

            <a href="Rezervo.php"
                style="padding:8px 14px; background:rgba(255,255,255,0.08); color:#ff6b6b; border-radius:6px; text-decoration:none; border:1px solid rgba(255,255,255,0.15);">
                ✕ Reset
            </a>
        </div>


        <div id="ajax-msg" style="display:none; width:fit-content; margin:0 auto 15px; padding:10px 20px; border-radius:8px; font-weight:600; font-size:14px;"></div>


        <div class="page-wrap" id="veturat-list">
            <?php if (empty($veturat)): ?>
                <p style="text-align:center; color:rgba(255,255,255,0.4); padding:40px;">
                    Nuk u gjetën vetura me këto filtra.
                </p>
            <?php endif; ?>

            <?php foreach ($veturat as $v):
                $vid    = $v['id'];
                $idKey  = 'car' . $vid;
                $photos = $fotoMap[$vid] ?? [$v['foto_kryesore'] ?? 'Photos/placeholder.png'];
                $brandSlug = strtolower($v['marka']);
            ?>
                <div class="car-gallery-container" id="car-<?= $vid ?>" data-brand="<?= htmlspecialchars($brandSlug) ?>">


                    <div class="car-gallery">
                        <img id="mainPhoto-<?= $idKey ?>" src="<?= htmlspecialchars($photos[0]) ?>" alt="<?= htmlspecialchars($v['modeli']) ?>">
                        <button class="arrow left" onclick="prevPhoto('<?= $idKey ?>')">&#10094;</button>
                        <button class="arrow right" onclick="nextPhoto('<?= $idKey ?>')">&#10095;</button>
                        <div class="thumbs" id="thumbs-<?= $idKey ?>">
                            <?php foreach ($photos as $j => $foto): ?>
                                <img src="<?= htmlspecialchars($foto) ?>" onclick="jumpPhoto('<?= $idKey ?>',<?= $j ?>)">
                            <?php endforeach; ?>
                        </div>
                    </div>


                    <div class="car-info">
                        <h2><?= htmlspecialchars($v['marka']) ?> <?= htmlspecialchars($v['modeli']) ?></h2>
                        <div class="type"><?= htmlspecialchars($v['kategoria']) ?></div>

                        <div class="specs">
                            <div class="spec">⚡ <?= htmlspecialchars($v['fuqia']) ?></div>
                            <div class="spec">⛽ <?= htmlspecialchars($v['karburanti']) ?></div>
                            <div class="spec">🔄 Automatik</div>
                            <div class="spec">📅 <?= htmlspecialchars($v['modeli_viti']) ?></div>
                        </div>

                        <div class="price">
                            <?= number_format($v['cmimi_ditor'], 0) ?>€
                            <span class="meta">/ dita</span>
                        </div>


                        <?php if (isset($_SESSION['user'])): ?>
                            <button class="reserve" onclick="rezervoVetura(<?= $vid ?>, '<?= htmlspecialchars(addslashes($v['marka'] . ' ' . $v['modeli'])) ?>', <?= $v['cmimi_ditor'] ?>)">
                                🚗 Rezervo Tani
                            </button>
                        <?php else: ?>
                            <a href="Kyqu.php">
                                <button class="reserve">🔐 Kyçu për të rezervuar</button>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<script src="assets/RezervoPage.js"></script>
<?php include "includes/footer.php"; ?>
