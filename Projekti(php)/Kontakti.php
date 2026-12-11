<?php
require_once __DIR__ . '/includes/security.php';
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/mail(kontakti).php';

requireLogin();

$errors = [];

$emri = $_SESSION["user"]["emri"] ?? "";
$mbiemri = $_SESSION["user"]["mbiemri"] ?? "";
$email = $_SESSION["user"]["email"] ?? "";
$telefoni = $mesazhi = "";

$emriBorder = $mbiemriBorder = $emailBorder = $telefoniBorder = $mesazhiBorder = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_verify(); // V8: refuzon POST pa token të vlefshëm (403)

    $emri = $_POST["emri"];
    $mbiemri = $_POST["mbiemri"];
    $email = $_POST["email"];
    $telefoni = $_POST["telefoni"];
    $mesazhi = $_POST["mesazhi"];

    
    if (!$emri) {
        $errors["emri"] = "Shkruaj emrin";
        $emriBorder = "border:2px solid red;";
    } elseif (!preg_match("/^[a-zA-Z]+$/", $emri)) {
        $errors["emri"] = "Vetëm shkronja!";
        $emriBorder = "border:2px solid red;";
    }

   
    if (!$mbiemri) {
        $errors["mbiemri"] = "Shkruaj mbiemrin";
        $mbiemriBorder = "border:2px solid red;";
    } elseif (!preg_match("/^[a-zA-Z]+$/", $mbiemri)) {
        $errors["mbiemri"] = "Vetëm shkronja!";
        $mbiemriBorder = "border:2px solid red;";
    }

    
    if (!$email) {
        $errors["email"] = "Shkruaj email";
        $emailBorder = "border:2px solid red;";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email jo valid!";
        $emailBorder = "border:2px solid red;";
    }

  
    if (!$telefoni) {
        $errors["telefoni"] = "Shkruaj numrin";
        $telefoniBorder = "border:2px solid red;";
    } elseif (!preg_match("/^\+[0-9]{8,15}$/", $telefoni)) {
        $errors["telefoni"] = "Numër gabim!";
        $telefoniBorder = "border:2px solid red;";
    }

    
    if (!$mesazhi) {
        $errors["mesazhi"] = "Shkruaj mesazhin";
        $mesazhiBorder = "border:2px solid red;";
    }

  
    if (empty($errors)) {
        try {
            $db = getDB();
            $stmt = $db->prepare('INSERT INTO kontakti (user_id, emri, mbiemri, email, telefoni, message) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$_SESSION["user"]["id"], $emri, $mbiemri, $email, $telefoni, $mesazhi]);

            $adminSubject = "Mesazh nga $emri $mbiemri";
            $adminBody = "Email: $email\nTelefon: $telefoni\nMesazh:\n$mesazhi";
            list($adminSent, $adminError) = sendSmtpMail(
                'rentacarluxury2010@gmail.com',
                'Rent a Car Luxury',
                $adminSubject,
                $adminBody
            );

            $userSubject = "Konfirmim: Mesazhi juaj u pranua";
            $userBody = "Përshëndetje $emri $mbiemri,\n\nMesazhi juaj është pranuar me sukses në Rent a Car Luxury.\nNe do t'ju kontaktojmë së shpejti në emailin tuaj.\n\nMesazhi juaj:\n$mesazhi\n\nFaleminderit që na kontaktuat!\nRent a Car Luxury";
            list($userSent, $userError) = sendSmtpMail(
                $email,
                "$emri $mbiemri",
                $userSubject,
                $userBody
            );

            if (!$adminSent && !$userSent) {
                $_SESSION["error"] = "Mesazhi u ruajt, por email nuk dërgohet: $adminError; $userError";
            } elseif (!$adminSent) {
                $_SESSION["error"] = "Mesazhi u ruajt, por njoftimi për administratorin nuk u dërgoi: $adminError";
            } elseif (!$userSent) {
                $_SESSION["error"] = "Mesazhi u ruajt, por konfirmimi për ju nuk arriti: $userError";
            } else {
                $_SESSION["success"] = "Mesazhi u ruajt dhe ju morët një email konfirmimi.";
            }

            header("Location: Kontakti.php");
            exit();
        } catch (Exception $e) {
            $errors['general'] = 'Gabim tek serveri.';
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<main>

<div id="containerkontakto">

    
    <div id="left1">

        <form method="POST">
            <?= csrf_field() ?>

            <?php if (!empty($errors['general'])): ?>
                <p style="margin-top:15px; color:#ff6666; font-weight:bold;">
                    <?= htmlspecialchars($errors['general']) ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($_SESSION['error'])): ?>
                <p style="margin-top:15px; color:#ff6666; font-weight:bold;">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <?php unset($_SESSION['error']); ?>
                </p>
            <?php endif; ?>

            <fieldset>
                <label>Na Kontaktoni</label><br><br>

                <input class="inputat" type="text" name="emri"
                placeholder="<?= $errors['emri'] ?? 'Emri' ?>"
                value="<?= htmlspecialchars($emri) ?>"
                style="<?= $emriBorder ?>"><br><br>

                <input class="inputat" type="text" name="mbiemri"
                placeholder="<?= $errors['mbiemri'] ?? 'Mbiemri' ?>"
                value="<?= htmlspecialchars($mbiemri) ?>"
                style="<?= $mbiemriBorder ?>"><br><br>

                <input class="inputat" type="email" name="email"
                placeholder="<?= $errors['email'] ?? 'Email' ?>"
                value="<?= htmlspecialchars($email) ?>"
                style="<?= $emailBorder ?>"><br><br>

                <input class="inputat" type="text" name="telefoni"
                placeholder="<?= $errors['telefoni'] ?? 'Numri Telefonit' ?>"
                value="<?= htmlspecialchars($telefoni) ?>"
                style="<?= $telefoniBorder ?>"><br><br>

                <textarea name="mesazhi"
                placeholder="<?= $errors['mesazhi'] ?? 'Mesazhi' ?>"
                style="<?= $mesazhiBorder ?>"><?= htmlspecialchars($mesazhi) ?></textarea><br><br>

                <button id="butonisubmit" type="submit">Dergo</button>

               
                <?php if(isset($_SESSION["success"])): ?>
                    <p style="margin-top:15px; color:lightgreen; font-weight:bold;">
                        <?= $_SESSION["success"]; unset($_SESSION["success"]); ?>
                    </p>
                <?php endif; ?>

            </fieldset>

        </form>

    </div>

  
    <div id="right1">

        <p>Nje tutorial i shkurt si te na kontaktoni:</p>

        <video  id = "video1" width="300" autoplay loop muted>
            <source src="./Video/tutorial_per_kontakto.mp4" type="video/mp4">
        </video>

        <br><br>

        <div class="kontakti2">
            <img id="lokacioni1" src="./Logo/Location_icon.png">
            <p>Bregu i Diellit</p>
        </div>

        <hr>

        <div class="kontakti2">
            <div class="kontakti-item">
                <p>Email:</p>
                <a class="effect" href="mailto:rentacarluxury@gmail.com">
                    rentacarluxury@gmail.com
                </a>
            </div>

            <div class="kontakti-item">
                <p>Tel:</p>
                <a class="effect" href="tel:+38345666999">
                    +38345666999
                </a>
            </div>
        </div>

        <hr>

      
        <?php
        $socials = [
            ["link" => "https://www.facebook.com/", "img" => "Facebook.png"],
            ["link" => "https://www.instagram.com/", "img" => "instagram-logo.png"],
            ["link" => "https://www.tiktok.com/en/", "img" => "Tik tok-logo.png"],
            ["link" => "https://www.whatsapp.com/?lang=en", "img" => "whatsapp.png"]
        ];
        ?>

        <p>Na ndiqni ne:</p>

        <div id="images">
            <?php foreach($socials as $s): ?>
                <a href="<?= $s['link'] ?>" target="_blank">
                    <img src="./Logo/<?= $s['img'] ?>">
                </a>
            <?php endforeach; ?>
        </div>

    </div>

</div>

</main>

<?php include "includes/footer.php"; ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="./assets/Kontakti.js"></script>

