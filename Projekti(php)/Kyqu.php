
<?php
require_once __DIR__ . "/includes/security.php";
session_start();

require_once __DIR__ . "/db.php";

$error = "";
$email = "";

function cleanInput($value) {
    return trim((string)$value);
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = cleanInput($_POST["email"] ?? "");
    $password = (string)($_POST["password"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email nuk eshte valid!";
    } elseif (strlen($password) < 4) {
        $error = "Fjalekalimi duhet te kete minimum 4 karaktere!";
    } else {
        try {
            $db = getDB();

            $stmt = $db->prepare(
                "SELECT id, emri, mbiemri, email, password_hash, telefoni, qyteti, role
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );

            $stmt->execute([
                "email" => $email
            ]);

            $user = $stmt->fetch();

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);

                $_SESSION["user"] = [
                    "id" => $user["id"],
                    "emri" => $user["emri"],
                    "mbiemri" => $user["mbiemri"],
                    "email" => $user["email"],
                    "telefoni" => $user["telefoni"],
                    "qyteti" => $user["qyteti"],
                    "role" => $user["role"]
                ];

                if ($user["role"] === "admin") {
                    header("Location: admin-dashboard.php");
                } else {
                    header("Location: profili.php");
                }

                exit;
            }

            $error = "Email ose fjalekalim gabim!";
        } catch (PDOException $e) {
            $error = "Ndodhi nje gabim gjate lidhjes me databazen.";
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<main>
<div class="login-bg">

    <div class="login-box">

        <h2 class="title">Kyqu</h2>

        <p class="subtitle">
            Nese nuk keni nje llogari te krijuar ne Rent a Car Luxury
            <a href="Regjistrohu.php" class="gold-link">regjistrohuni tani</a>.
        </p>

        <?php if ($error): ?>
            <p style="color:red;"><?php echo e($error); ?></p>
        <?php endif; ?>

        <?php if (isset($_GET["reset"])): ?>
            <p style="color:lightgreen; margin-bottom:10px;">
                Instruksionet per rikthim do t'i merrni ne email.
            </p>
        <?php endif; ?>

        <form method="POST" action="Kyqu.php">

            <input name="email" class="input" type="email"
                value="<?php echo e($email); ?>"
                placeholder="Email" required>

            <input name="password" class="input" type="password"
                placeholder="Fjalekalimi" required>

            <a href="?reset=true" class="forgot">Kam harruar fjalekalimin</a>

            <button class="btn-login" type="submit">Kyqu</button>

        </form>

    </div>
</div>
</main>

<?php include "includes/footer.php"; ?>