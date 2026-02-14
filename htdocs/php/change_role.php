<?php
require("../php/repeat.php");
page_start();
echo'<!DOCTYPE html>
<html>
<head>
    <title>Szerepkör Módosítás</title>';
    css();
echo '</head>
<body>';
if (isset($_POST['user_id']) && isset($_POST['role_id']) && role($_SESSION['user-id'], "Admin")){
    $user = $_POST['user_id'];
    $role = $_POST['role_id'];

    // Kapcsolódás az adatbázishoz
    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
    mysqli_query($conn, "SET NAMES UTF8");
    mysqli_set_charset($conn, 'utf8');

    // Teszt adatainak frissítése
    $update = "UPDATE users SET `role` = ".$role." WHERE f_id = ".$user.";";
    mysqli_query($conn, $update);

    echo "Sikeres adatváltoztatás!";
    // Kapcsolat bezárása
    mysqli_close($conn);

    header("Location: ../aloldal/admin.php");
    exit();
} else {
    echo "Hiba történt a módosítás közben!";
    exit();
}
echo '</body>
        </html>';
?>