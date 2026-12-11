<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

$has = !empty($_SESSION["lokacioni_pranimit"])
    && !empty($_SESSION["data_pranimit"])
    && !empty($_SESSION["data_dorezimit"]);

echo json_encode(["has_dates" => $has]);
?>