<?php
require_once __DIR__ . "/security.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = basename($_SERVER["PHP_SELF"]);

$nav = [
    ["name" => "REZERVO NJE VETURE", "link" => "Rezervo.php"],
    ["name" => "NA KONTAKTONI", "link" => "Kontakti.php"],
    ["name" => "RRETH NESH", "link" => "Rreth-Nesh.php"],
    ["name" => "REGJISTROHU", "link" => "Regjistrohu.php"],
    ["name" => "KYQU", "link" => "Kyqu.php"],
    ["name" => "PROFILI", "link" => "profili.php"]
];

$styles = [
    "index.php" => "FaqjaKryesore.css",
    "Kontakti.php" => "Kontakti.css",
    "Kyqu.php" => "Kyqu.css",
    "Regjistrohu.php" => "Regjistrohu.css",
    "Rezervo.php" => "Rezervo.css",
    "KonfirmoRezervimin.php" => "KonfirmoRezervimin.css",
    "Rreth-Nesh.php" => "Rreth-Nesh.css",
    "luxury.php" => "Rezervo.css",
    "premium-luxury.php" => "Rezervo.css",
    "ultra-luxury.php" => "Rezervo.css",
    "profili.php" => "profili.css",
    "admin-dashboard.php" => "admin-dashboard.css"
];
?>

<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<title>Rent a Car Luxury</title>

<link rel="stylesheet" href="assets/styleheader.css">
<link rel="stylesheet" href="assets/stylefooter.css">

<?php if (isset($styles[$page])): ?>
<link rel="stylesheet" href="assets/<?php echo htmlspecialchars($styles[$page], ENT_QUOTES, "UTF-8"); ?>">
<?php endif; ?>

</head>

<body>

<header class="header">

    <div class="logo">
        <a href="index.php">
            <video autoplay muted loop playsinline>
                <source src="Logo/WebLogo2.mp4" type="video/mp4">
                <img src="Logo/Logo.png" alt="Rent a Car Luxury">
            </video>
        </a>
    </div>

    <nav class="nav-links">
        <?php foreach ($nav as $n): ?>
            <?php
            if (isset($_SESSION["user"]) && ($n["link"] === "Kyqu.php" || $n["link"] === "Regjistrohu.php")) {
                continue;
            }

            if (!isset($_SESSION["user"]) && $n["link"] === "profili.php") {
                continue;
            }
            ?>
            <a href="<?php echo htmlspecialchars($n["link"], ENT_QUOTES, "UTF-8"); ?>"
               class="<?php echo ($page === $n["link"]) ? "active" : ""; ?>">
                <?php echo htmlspecialchars($n["name"], ENT_QUOTES, "UTF-8"); ?>
            </a>
        <?php endforeach; ?>

        <?php if (isset($_SESSION["user"]) && ($_SESSION["user"]["role"] ?? "") === "admin"): ?>
            <a href="admin-dashboard.php" class="<?php echo ($page === "admin-dashboard.php") ? "active" : ""; ?>">ADMIN</a>
        <?php endif; ?>

        <?php if (isset($_SESSION["user"])): ?>
            <a href="includes/logout.php">LOGOUT</a>
        <?php endif; ?>
    </nav>

    <div class="lang">
        <select class="lang-select">
            <option>AL</option>
            <option>EN</option>
            <option>DE</option>
        </select>
    </div>

</header>
