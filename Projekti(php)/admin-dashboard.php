<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/classes/user.php";
require_once __DIR__ . "/classes/contact.php";
require_once __DIR__ . "/classes/reservation.php";
require_once __DIR__ . "/classes/vehicle.php";
require_once __DIR__ . "/includes/csrf.php";

requireAdmin();
csrf_verify(); // V8: çdo veprim POST i panelit kërkon token të vlefshëm

$user = $_SESSION["user"];
$isSuperAdmin = isset($user["email"]) && trim(strtolower($user["email"])) === "admin@gmail.com";
$deleteSuccess = null;
$deleteError = null;
$createSuccess = null;
$createError = null;
$vehicleCreateSuccess = null;
$vehicleCreateError = null;
$createData = [
    "emri" => "",
    "mbiemri" => "",
    "email" => "",
    "telefoni" => "",
    "qyteti" => ""
];
$vehicleCreateData = [
    "marka" => "",
    "modeli" => "",
    "fuqia" => "",
    "karburanti" => "",
    "cmimi_ditor" => "",
    "kategoria" => "",
    "modeli_viti" => "",
    "foto_kryesore" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["create_user"]) || isset($_POST["create_admin"])) {
        $createData = [
            "emri" => User::clean($_POST["emri"] ?? ""),
            "mbiemri" => User::clean($_POST["mbiemri"] ?? ""),
            "email" => User::clean($_POST["email"] ?? ""),
            "telefoni" => User::clean($_POST["telefoni"] ?? ""),
            "qyteti" => User::clean($_POST["qyteti"] ?? "")
        ];
        $password = $_POST["password"] ?? "";
        $passwordConfirm = $_POST["password_confirm"] ?? "";
        $role = isset($_POST["create_admin"]) ? "admin" : "user";

        if ($role === "admin" && !$isSuperAdmin) {
            $createError = "Vetëm admini kryesor mund të krijojë administratorë të rinj.";
        } elseif ($createData["emri"] === "" || $createData["mbiemri"] === "" || $createData["email"] === "" || $password === "" || $passwordConfirm === "") {
            $createError = "Plotësoni të gjitha fushat e detyrueshme.";
        } elseif (!User::validateEmail($createData["email"])) {
            $createError = "Email-i i dhënë nuk është i vlefshëm.";
        } elseif ($password !== $passwordConfirm) {
            $createError = "Fjalëkalimet nuk përputhen.";
        } elseif (strlen($password) < 6) {
            $createError = "Fjalëkalimi duhet të jetë të paktën 6 karaktere.";
        } elseif (User::emailExists($createData["email"])) {
            $createError = "Email-i tashmë është përdorur.";
        } else {
            $newUserData = array_merge($createData, [
                "password" => $password,
                "role" => $role,
                "license_photo" => null
            ]);

            if (User::create($newUserData)) {
                $createSuccess = $role === "admin"
                    ? "Administrator i ri u krijua me sukses."
                    : "Përdoruesi i ri u krijua me sukses.";
                $createData = ["emri" => "", "mbiemri" => "", "email" => "", "telefoni" => "", "qyteti" => ""];
            } else {
                $createError = "Ndodhi një problem gjatë krijimit të përdoruesit.";
            }
        }
    } elseif (isset($_POST["delete_user_id"])) {
        $deleteId = (int) $_POST["delete_user_id"];

        if ($deleteId === (int) $user["id"]) {
            $deleteError = "Nuk mund të fshini veten vetë.";
        } else {
            $targetUser = User::findById($deleteId);

            if (!$targetUser) {
                $deleteError = "Përdoruesi nuk u gjet.";
            } elseif ($targetUser["role"] === "admin" && !$isSuperAdmin) {
                $deleteError = "Nuk mund të fshihet një administrator tjetër.";
            } elseif (User::deleteById($deleteId)) {
                $deleteSuccess = "Përdoruesi u fshi me sukses.";
            } else {
                $deleteError = "Ndodhi një problem gjatë fshirjes.";
            }
        }
    } elseif (isset($_POST["delete_message_id"])) {
        $deleteId = (int) $_POST["delete_message_id"];

        if (Contact::deleteById($deleteId)) {
            $deleteSuccess = "Mesazhi u fshi me sukses.";
        } else {
            $deleteError = "Ndodhi një problem gjatë fshirjes së mesazhit.";
        }
    } elseif (isset($_POST["change_role_id"]) && isset($_POST["new_role"])) {
        $targetId = (int)$_POST["change_role_id"];
        $newRole = $_POST["new_role"] === "admin" ? "admin" : "user";

        if (!$isSuperAdmin) {
            $deleteError = "Vetëm admin@gmail.com mund të ndryshojë rolet.";
        } else {
            $targetUser = User::findById($targetId);
            if ($targetUser) {
                if (User::updateRole($targetId, $newRole)) {
                    $deleteSuccess = "Roli i përdoruesit u përditësua në " . strtoupper($newRole) . ".";
                } else {
                    $deleteError = "Ndodhi një gabim gjatë ndryshimit të rolit.";
                }
            } else {
                $deleteError = "Përdoruesi nuk u gjet.";
            }
        }
    } elseif (isset($_POST["create_vehicle"])) {
        $vehicleCreateData = [
            "marka" => trim($_POST["marka"] ?? ""),
            "modeli" => trim($_POST["modeli"] ?? ""),
            "fuqia" => trim($_POST["fuqia"] ?? ""),
            "karburanti" => trim($_POST["karburanti"] ?? ""),
            "cmimi_ditor" => trim($_POST["cmimi_ditor"] ?? trim($_POST["cmimi"] ?? "")),
            "kategoria" => trim($_POST["kategoria"] ?? ""),
            "modeli_viti" => trim($_POST["modeli_viti"] ?? ""),
            "foto_kryesore" => ""
        ];

        $uploadedPhotoPath = null;
        if (isset($_FILES["foto_kryesore_file"]) && $_FILES["foto_kryesore_file"]["error"] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES["foto_kryesore_file"];
            if ($file["error"] === UPLOAD_ERR_OK) {
                $allowed = ["image/jpeg", "image/png"];
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file["tmp_name"]);
                finfo_close($finfo);
                
                if (!in_array($mime, $allowed)) {
                    $vehicleCreateError = "Lejohet vetëm JPG/PNG.";
                } elseif ($file["size"] > 5 * 1024 * 1024) {
                    $vehicleCreateError = "Skedari duhet të jetë nën 5MB.";
                } else {
                    $ext = $mime === "image/png" ? ".png" : ".jpg";
                    $targetName = uniqid("vehicle_") . $ext;
                    $targetDir = __DIR__ . "/uploads/vehicles/";
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }
                    $target = $targetDir . $targetName;
                    if (!move_uploaded_file($file["tmp_name"], $target)) {
                        $vehicleCreateError = "Ngarkimi i fotos dështoi.";
                    } else {
                        $uploadedPhotoPath = "uploads/vehicles/" . $targetName;
                    }
                }
            } else {
                $vehicleCreateError = "Gabim me skedarin e fotos.";
            }
        }

        if ($vehicleCreateError === null) {
            if ($vehicleCreateData["marka"] === "" || $vehicleCreateData["modeli"] === "" || $vehicleCreateData["cmimi_ditor"] === "" || $vehicleCreateData["kategoria"] === "") {
                $vehicleCreateError = "Plotësoni marka, modeli, çmimin dhe kategorinë.";
            } elseif (!is_numeric($vehicleCreateData["cmimi_ditor"])) {
                $vehicleCreateError = "Çmimi duhet të jetë një numër i vlefshëm.";
            } else {
                if ($uploadedPhotoPath !== null) {
                    $vehicleCreateData["foto_kryesore"] = $uploadedPhotoPath;
                }

                if (Vehicle::create($vehicleCreateData)) {
                    $vehicleCreateSuccess = "Vetura u shtua me sukses.";
                    $vehicleCreateData = [
                        "marka" => "",
                        "modeli" => "",
                        "fuqia" => "",
                        "karburanti" => "",
                        "cmimi_ditor" => "",
                        "kategoria" => "",
                        "modeli_viti" => "",
                        "foto_kryesore" => ""
                    ];
                } else {
                    $vehicleCreateError = "Ndodhi një problem gjatë shtimit të veturës.";
                }
            }
        }
    } elseif (isset($_POST["update_reservation_status"]) && isset($_POST["reservation_id"])) {
        $resId = (int)$_POST["reservation_id"];
        $newStatus = $_POST["update_reservation_status"];
        
        if ($newStatus === "accepted" || $newStatus === "refused") {
            if ($newStatus === "refused") {
                $success = Reservation::deleteById($resId);
                $message = "Rezervimi i refuzuar u fshi automatikisht.";
            } else {
                $success = Reservation::updateStatus($resId, $newStatus);
                $message = "Statusi i rezervimit u përditësua me sukses në: " . strtoupper($newStatus);
            }

            if ($success) {
                $deleteSuccess = $message;
            } else {
                $deleteError = "Ndodhi një gabim gjatë ndryshimit të statusit.";
            }
        }
    }
}

Reservation::deleteRefused();

$totalUsers = User::countByRole("user");
$totalAdmins = User::countByRole("admin");
$allUsers = User::all();
$allMessages = Contact::all();
$totalMessages = count($allMessages);
$allReservations = Reservation::all();
$totalReservations = count($allReservations);
$allVehicles = Vehicle::all();
$totalVehicles = count($allVehicles);
?>

<?php include "includes/header.php"; ?>

<main class="profile-container admin-dashboard">
    <?php if ($deleteSuccess): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($deleteSuccess, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($deleteError): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($deleteError, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($createSuccess): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($createSuccess, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>
    <?php if ($createError): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($createError, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <div class="profile-header">
        <div class="profile-image">
            <?php echo strtoupper(substr($user["emri"], 0, 1)); ?>
        </div>

        <div class="profile-info">
            <h1>Paneli i Administratorit</h1>
            <p>Mirësevini, <?php echo htmlspecialchars($user["emri"] . " " . $user["mbiemri"], ENT_QUOTES, "UTF-8"); ?></p>
            <span class="role"><?php echo strtoupper($user["role"] ?? ""); ?></span>
        </div>
    </div>

    <div class="profile-grid admin-overview">
        <div class="card">
            <h2>Përdoruesit</h2>
            <p class="stat-number"><?php echo $totalUsers; ?></p>
            <p>Numri i përdoruesve të regjistruar.</p>
        </div>

        <div class="card">
            <h2>Administratorët</h2>
            <p class="stat-number"><?php echo $totalAdmins; ?></p>
            <p>Numri i administratorëve aktivë.</p>
        </div>

        <div class="card">
            <h2>Mesazhet</h2>
            <p class="stat-number"><?php echo $totalMessages; ?></p>
            <p>Mesazhe të pranuara nga forma e kontaktit.</p>
        </div>

        <div class="card">
            <h2>Rezervimet</h2>
            <p class="stat-number"><?php echo $totalReservations; ?></p>
            <p>Numri total i rezervimeve të kryera.</p>
        </div>

        <div class="card">
            <h2>Veturat</h2>
            <p class="stat-number"><?php echo $totalVehicles; ?></p>
            <p>Numri i veturave në flotë.</p>
        </div>
    </div>

    <div class="card admin-add-user">
        <h2>Shto përdorues/admin të ri</h2>
        <form method="post" class="admin-add-form"><?= csrf_field() ?>
            <div class="form-field">
                <label for="emri">Emri</label>
                <input type="text" id="emri" name="emri" value="<?php echo htmlspecialchars($createData["emri"], ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-field">
                <label for="mbiemri">Mbiemri</label>
                <input type="text" id="mbiemri" name="mbiemri" value="<?php echo htmlspecialchars($createData["mbiemri"], ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($createData["email"], ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-field">
                <label for="telefoni">Telefoni</label>
                <input type="text" id="telefoni" name="telefoni" value="<?php echo htmlspecialchars($createData["telefoni"], ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="form-field">
                <label for="qyteti">Qyteti</label>
                <input type="text" id="qyteti" name="qyteti" value="<?php echo htmlspecialchars($createData["qyteti"], ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="form-field">
                <label for="password">Fjalëkalimi</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-field">
                <label for="password_confirm">Përsërit fjalëkalimin</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <?php if ($isSuperAdmin): ?>
                <div class="form-field role-selection">
                    <p>Zgjidhni rolin për llogarinë e re:</p>
                    <button type="submit" name="create_user" class="btn btn-primary">Krijo si përdorues</button>
                    <button type="submit" name="create_admin" class="btn btn-primary">Krijo si administrator</button>
                </div>
            <?php else: ?>
                <input type="hidden" name="role" value="user">
                <div class="form-field role-selection">
                    <p>Roli i llogarisë së re do të jetë <strong>Përdorues</strong>.</p>
                    <button type="submit" name="create_user" class="btn btn-primary">Krijo përdorues</button>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Veprime</h2>
        <p class="stat-number">Menu</p>
        <p>Shihni dhe administroni përdoruesit dhe rezervimet.</p>
    </div>

    <!-- 1. LISTA E PERDORUESVE -->
    <div class="card admin-users">
        <h2>Lista e përdoruesve</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Emri</th>
                        <th>Email</th>
                        <th>Telefoni</th>
                        <th>Qyteti</th>
                        <th>Roli</th>
                        <th>Veprime</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allUsers as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["emri"] . " " . $row["mbiemri"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($row["telefoni"] ?: "N/A", ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($row["qyteti"] ?: "N/A", ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo strtoupper(htmlspecialchars($row["role"], ENT_QUOTES, "UTF-8")); ?></td>
                            <td>
                                <?php
                                    $isSelf = (int) $row["id"] === (int) $user["id"];
                                    $canDelete = !$isSelf && ($row["role"] !== "admin" || $isSuperAdmin);
                                ?>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    
                                    <?php if ($isSuperAdmin && !$isSelf): ?>
                                        <?php $nextRole = $row["role"] === "admin" ? "user" : "admin"; ?>
                                        <form method="post" action="admin-dashboard.php" style="display:inline;"><?= csrf_field() ?>
                                            <input type="hidden" name="change_role_id" value="<?php echo (int)$row["id"]; ?>">
                                            <input type="hidden" name="new_role" value="<?php echo $nextRole; ?>">
                                            <button type="submit" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;" onclick="return confirm('A jeni i sigurt që dëshironi t\'ia ndryshoni rolin në <?php echo strtoupper($nextRole); ?>?');">
                                                Ndërroja Rolin
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($canDelete): ?>
                                        <form class="user-delete-form" method="post" action="admin-dashboard.php" style="display:inline;"><?= csrf_field() ?>
                                            <input type="hidden" name="delete_user_id" value="<?php echo (int) $row["id"]; ?>">
                                            <button type="submit" class="user-delete-button" onclick="return confirm('A jeni i sigurt që dëshironi ta fshini këtë përdorues?');">
                                                Fshij
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <?php if (!$isSuperAdmin || $isSelf): ?>
                                            <span style="color: #aaa; font-size: 13px;">Nuk mund të fshihet</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card admin-users">
        <h2>Shto veturë të re</h2>
        <?php if ($vehicleCreateSuccess): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($vehicleCreateSuccess, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($vehicleCreateError): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($vehicleCreateError, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="admin-add-form"><?= csrf_field() ?>
            <div class="form-field">
                <label for="marka">Marka</label>
                <input type="text" id="marka" name="marka" value="<?php echo htmlspecialchars($vehicleCreateData['marka'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-field">
                <label for="modeli">Modeli</label>
                <input type="text" id="modeli" name="modeli" value="<?php echo htmlspecialchars($vehicleCreateData['modeli'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-field">
                <label for="fuqia">Fuqia</label>
                <input type="text" id="fuqia" name="fuqia" value="<?php echo htmlspecialchars($vehicleCreateData['fuqia'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-field">
                <label for="karburanti">Karburanti</label>
                <input type="text" id="karburanti" name="karburanti" value="<?php echo htmlspecialchars($vehicleCreateData['karburanti'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-field">
                <label for="cmimi_ditor">Çmimi Ditor</label>
                <input type="text" id="cmimi_ditor" name="cmimi_ditor" value="<?php echo htmlspecialchars($vehicleCreateData['cmimi_ditor'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-field">
                <label for="modeli_viti">Viti i Modelit</label>
                <input type="text" id="modeli_viti" name="modeli_viti" value="<?php echo htmlspecialchars($vehicleCreateData['modeli_viti'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-field">
                <label for="kategoria">Kategoria</label>
                <input type="text" id="kategoria" name="kategoria" value="<?php echo htmlspecialchars($vehicleCreateData['kategoria'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-field">
                <label for="foto_kryesore_file">Foto Kryesore *</label>
                <input type="file" id="foto_kryesore_file" name="foto_kryesore_file" accept="image/jpeg,image/png" required>
                <small style="display:block; color:#ccc; margin-top:4px;">Zgjedhni një foto JPG ose PNG (max 5MB)</small>
            </div>
            <input type="hidden" name="disponueshme" value="1">
            <button type="submit" name="create_vehicle" class="btn btn-primary">Shto veturë</button>
        </form>
    </div>

    <div class="card admin-users">
        <h2>Lista e veturave</h2>
        <input type="hidden" id="csrf-token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
        <div id="ajaxVehicleMessage" style="margin-bottom: 12px; font-weight: bold;"></div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Marka</th>
                        <th>Modeli</th>
                        <th>Fuqia</th>
                        <th>Karburanti</th>
                        <th>Çmimi</th>
                        <th>Kategoria</th>
                        <th>Veprime</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allVehicles)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #aaa;">Nuk ka asnjë veturë.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allVehicles as $vehicle): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($vehicle['marka'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['modeli'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['fuqia'] ?: 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['karburanti'] ?: 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['cmimi_ditor'], ENT_QUOTES, 'UTF-8'); ?> €</td>
                                <td><?php echo htmlspecialchars($vehicle['kategoria'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <button type="button" class="btn btn-danger vehicle-delete-ajax" data-id="<?php echo (int) $vehicle['id']; ?>" onclick="return false;">
                                        Fshij
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. LISTA E REZERVIMEVE (DIZENJUAR SAKTËSISHT SI TË TJERAT) -->
    <div class="card admin-users">
        <h2>Lista e rezervimeve</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Klienti</th>
                        <th>Email</th>
                        <th>Vetura</th>
                        <th>Data Pranimit</th>
                        <th>Data Dorëzimit</th>
                        <th>Ditët</th>
                        <th>Çmimi</th>
                        <th>Roli</th> <!-- Përdoret si shtyllë strukturore për statusin -->
                        <th>Veprime</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allReservations)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; color: #aaa;">Nuk ka asnjë rezervim aktualisht.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allReservations as $res): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($res["user_emri"] . " " . $res["user_mbiemri"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($res["user_email"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars(($res["vehicle_marka"] ?? '') . ' ' . ($res["vehicle_modeli"] ?? ''), ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($res["data_pranimit"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($res["data_dorezimit"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo (int)$res["ditet"]; ?></td>
                                <td><strong><?php echo number_format($res["cmimi_total"], 2); ?> €</strong></td>
                                <td>
                                    <?php echo strtoupper(htmlspecialchars($res["statusi"], ENT_QUOTES, "UTF-8")); ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <?php $status = strtolower($res["statusi"]); ?>
                                        <?php if ($status === "pending"): ?>
                                            
                                            <!-- Butoni Prano (Stiluar me jeshile si Ndërroja Rolin) -->
                                            <form method="post" action="admin-dashboard.php" style="display:inline;"><?= csrf_field() ?>
                                                <input type="hidden" name="reservation_id" value="<?php echo (int)$res["id"]; ?>">
                                                <input type="hidden" name="update_reservation_status" value="accepted">
                                                <button type="submit" class="btn" style="padding: 6px 10px; font-size: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;" onclick="return confirm('A dëshironi ta pranoni këtë rezervim?');">
                                                    Prano
                                                </button>
                                            </form>
                                            
                                            <!-- Butoni Refuzo (Stiluar me të kuqe si Fshij) -->
                                            <form method="post" action="admin-dashboard.php" style="display:inline;"><?= csrf_field() ?>
                                                <input type="hidden" name="reservation_id" value="<?php echo (int)$res["id"]; ?>">
                                                <input type="hidden" name="update_reservation_status" value="refused">
                                                <button type="submit" class="user-delete-button" onclick="return confirm('A dëshironi ta refuzoni këtë rezervim?');">
                                                    Refuzo
                                                </button>
                                            </form>

                                        <?php else: ?>
                                            <span style="color: #aaa; font-size: 13px;">I procesuar</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. LISTA E MESAZHEVE -->
    <div class="card admin-messages">
        <h2>Lista e mesazheve</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Emri</th>
                        <th>Email</th>
                        <th>Telefoni</th>
                        <th>Mesazhi</th>
                        <th>Data</th>
                        <th>Veprime</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allMessages as $message): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($message["emri"] . " " . $message["mbiemri"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($message["email"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($message["telefoni"] ?: "N/A", ENT_QUOTES, "UTF-8"); ?></td>
                            <td class="message-cell"><?php echo nl2br(htmlspecialchars($message["message"], ENT_QUOTES, "UTF-8")); ?></td>
                            <td><?php echo htmlspecialchars($message["created_at"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td>
                                <form class="message-delete-form" method="post" action="admin-dashboard.php"><?= csrf_field() ?>
                                    <input type="hidden" name="delete_message_id" value="<?php echo (int) $message["id"]; ?>">
                                    <button type="submit" class="user-delete-button" onclick="return confirm('A jeni i sigurt që dëshironi ta fshini këtë mesazh?');">
                                        Fshij
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="./assets/admin-dashboard.js"></script>
<?php include "includes/footer.php"; ?>
