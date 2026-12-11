<?php
require_once __DIR__ . '/includes/security.php';
session_start();
require_once __DIR__ . '/db.php';

$errors = [];

$emri = $mbiemri = $email = $password = $confirmPassword = $telefoni = $qyteti = "";

$emriBorder = $mbiemriBorder = $emailBorder = $passwordBorder = $confirmPasswordBorder = $telefoniBorder = $qytetiBorder = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $emri = trim($_POST["emri"] ?? '');
    $mbiemri = trim($_POST["mbiemri"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirmPassword = $_POST["confirmPassword"] ?? '';
    $telefoni = trim($_POST["telefoni"] ?? '');
    $qyteti = trim($_POST["qyteti"] ?? '');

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
    } else {
        // check existing in DB
      
        try {
            $db = getDB();
            $stmt = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors["email"] = "Ky email është i përdorur!";
                $emailBorder = "border:2px solid red;";
            }
        } catch (Exception $e) {
            $errors["general"] = "Gabim tek serveri.";
        }
    }

    if (!$password) {
        $errors["password"] = "Shkruaj fjalëkalimin";
        $passwordBorder = "border:2px solid red;";
    }

    if (!$confirmPassword) {
        $errors["confirmPassword"] = "Konfirmo fjalëkalimin";
        $confirmPasswordBorder = "border:2px solid red;";
    } elseif ($password !== $confirmPassword) {
        $errors["password"] = "Nuk përputhen!";
        $errors["confirmPassword"] = "Nuk përputhen!";
        $passwordBorder = $confirmPasswordBorder = "border:2px solid red;";
    }

    if (!$telefoni) {
        $errors["telefoni"] = "Shkruaj numrin";
        $telefoniBorder = "border:2px solid red;";
    } elseif (!preg_match("/^\+[0-9]{8,15}$/", $telefoni)) {
        $errors["telefoni"] = "Numër gabim!";
        $telefoniBorder = "border:2px solid red;";
    }

    if (!$qyteti) {
        $errors["qyteti"] = "Shkruaj qytetin";
        $qytetiBorder = "border:2px solid red;";
    } elseif (!preg_match("/^[a-zA-Z]+$/u", $qyteti)) {
        $errors["qyteti"] = "Vetëm shkronja!";
        $qytetiBorder = "border:2px solid red;";
    }


    $licensePath = null;
    if (isset($_FILES['license_photo']) && $_FILES['license_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['license_photo'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg','image/png'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            if (!in_array($mime, $allowed)) {
                $errors['license_photo'] = 'Lejohet vetëm JPG/PNG.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors['license_photo'] = 'Skedari duhet të jetë nën 2MB.';
            } else {
                $ext = $mime === 'image/png' ? '.png' : '.jpg';
                $targetName = uniqid('lic_') . $ext;
                $targetDir = __DIR__ . '/uploads/licenses/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
                $target = $targetDir . $targetName;
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $errors['license_photo'] = 'Ngarkimi dështoi.';
                } else {

                    $licensePath = 'uploads/licenses/' . $targetName;
                }
            }
        } else {
            $errors['license_photo'] = 'Gabim me skedarin.';
        }
    }

    if (empty($errors)) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $db = getDB();
            $stmt = $db->prepare('INSERT INTO users (emri, mbiemri, email, password_hash, telefoni, qyteti, license_photo, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$emri, $mbiemri, $email, $hash, $telefoni, $qyteti, $licensePath, 'user']);

            setcookie("user_emri", $emri, time() + (86400 * 7), "/");
            $_SESSION["success"] = "Regjistrimi u krye me sukses!";

            header("Location: Kyqu.php");
            exit();
        } catch (Exception $e) {
            $errors['general'] = 'Gabim tek serveri: ' . $e->getMessage();
        }
    }
}
?>
<?php include "includes/header.php" ?>

<main>


<form id="forma" method="POST" action="Regjistrohu.php" enctype="multipart/form-data">
<div id="cointaineriregjistrohu">
<div id="cointainer1">

<label>Emri:</label><br>
<input type="text" name="emri" class="ngjyratbrendainput"
placeholder="<?php echo $errors['emri'] ?? 'Emri'; ?>"
style="<?php echo $emriBorder; ?>" id="emri" required><br>

<label>Mbiemri:</label><br>
<input type="text" name="mbiemri" class="ngjyratbrendainput"
placeholder="<?php echo $errors['mbiemri'] ?? 'Mbiemri'; ?>"
style="<?php echo $mbiemriBorder; ?>" id="mbiemri" required><br>

<label>Email:</label><br>
<input type="email" name="email" class="ngjyratbrendainput"
placeholder="<?php echo $errors['email'] ?? 'Email'; ?>"
style="<?php echo $emailBorder; ?>" required><br>

<label>Fjalëkalimi:</label><br>
<input type="password" name="password" class="ngjyratbrendainput"
placeholder="<?php echo $errors['password'] ?? 'Fjalëkalimi'; ?>"
style="<?php echo $passwordBorder; ?>" id="password" required><br>

<label>Konfirmo Fjalëkalimin</label><br>
<input type="password" name="confirmPassword" class="ngjyratbrendainput"
placeholder="<?php echo $errors['confirmPassword'] ?? 'Konfirmo fjalëkalimin'; ?>"
style="<?php echo $confirmPasswordBorder; ?>" id="confirmPassword" required><br>

</div>

<div id="cointainer2">

<div id="shoferi">
<h2>Të dhënat e shoferit:</h2>

<label>Ditëlindja</label><br>
<input type="date" class="ngjyratbrendainput" required><br>

<label>Foto e patentë shoferit:</label>

<input type="file" id="fileInput" name="license_photo" accept="image/png,image/jpeg" style="display:none;" />
<button type="button" id="image3" class="upload-license-btn" onclick="document.getElementById('fileInput').click();">Ngarko</button><button type="button" id="removeLicense" class="upload-license-btn" hidden>Heq</button><div id="uploadingIndicator" hidden style="display:inline-block; vertical-align:top; margin-left:16px; padding:8px; color:#f7f3e8;"></div><div id="licensePreviewWrapper" hidden style="display:inline-block; vertical-align:top; margin-left:16px;">
    <img id="licensePreview" src="" alt="Paraqitje e patentës" hidden style="max-width:220px; max-height:220px; object-fit:cover; border:1px solid #ccc; border-radius:4px; background:#fff;">
</div>
</div>

<div id="Kontaktoni">

<h2>Të dhënat e kontaktit</h2>

<label>Numri i telefonit:</label><br>
<input type="tel" name="telefoni" class="ngjyratbrendainput"
placeholder="<?php echo $errors['telefoni'] ?? 'Numri i telefonit'; ?>"
style="<?php echo $telefoniBorder; ?>" id="telefoni" required><br>

<label>Rruga:</label><br>
<input type="text" class="ngjyratbrendainput" placeholder="Rruga"><br>

<label>Qyteti:</label><br>
<input type="text" name="qyteti" class="ngjyratbrendainput"
placeholder="<?php echo $errors['qyteti'] ?? 'Qyteti'; ?>"
style="<?php echo $qytetiBorder; ?>" id="Qyteti" required><br>

</div>
<button id="submit" type="submit">Regjistrohu</button>
<?php if(isset($_SESSION["success"])): ?>
<p style="color:lightgreen; margin-top:10px;">
<?php echo $_SESSION["success"]; unset($_SESSION["success"]); ?>
</p>
<?php endif; ?>
</div>


</form>
</div>
</main>

<?php include "./includes/footer.php"; ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="./assets/Regjistrohu.js"></script>