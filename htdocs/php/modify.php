<?php
require("../php/repeat.php");
page_start();
echo'<!DOCTYPE html>
<html>
<head>
    <title>Szerkesztés</title>';
    css();
echo '</head>
<body>';
if (isset($_POST['teszt_nev']) && isset($_POST['min_pont']) && isset($_POST['kerdes']) && isset($_POST['jov']) && isset($_POST['rosszvalasz']) && isset($_POST['pont'])) {

    $test_id = $_SESSION["teszt-id"];

    $teszt_nev = $_POST['teszt_nev'];
    $min_pont = $_POST['min_pont'];
    $kerdesek = $_POST['kerdes'];
    $jo_valaszok = $_POST['jov'];
    $rossz_valaszok = $_POST['rosszvalasz'];
    $pontok = $_POST['pont'];

    // Kapcsolódás az adatbázishoz
    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
    mysqli_query($conn, "SET NAMES UTF8");
    mysqli_set_charset($conn, 'utf8');

    // Teszt adatainak frissítése
    $update_test_query = "UPDATE tests SET t_name = '$teszt_nev', min_point = '$min_pont' WHERE t_id = $test_id";
    mysqli_query($conn, $update_test_query);

    // Kérdések, válaszok és pontok frissítése
    foreach ($kerdesek as $q_id => $kerdes) {
        $kerdes = mysqli_real_escape_string($conn, $kerdes);
        $jo_valasz = mysqli_real_escape_string($conn, $jo_valaszok[$q_id]);
        $pont = mysqli_real_escape_string($conn, $pontok[$q_id]);

        // Kérdés adatainak frissítése
        $update_question_query = "UPDATE questions SET q_text = '$kerdes', points = '$pont' WHERE tq_id = $test_id AND q_id = $q_id";
        mysqli_query($conn, $update_question_query);

        // Jó válasz adatainak frissítése
        $jo_valasz = mysqli_real_escape_string($conn, $jo_valaszok[$q_id]);
        $update_good_answer_query = "UPDATE answers SET a_text = '$jo_valasz' WHERE question_id = $q_id AND is_good = true";
        mysqli_query($conn, $update_good_answer_query);

        // Rossz válaszok adatainak frissítése
        foreach ($rossz_valaszok as $q_id => $answer_array) {
            foreach ($answer_array as $a_id => $rossz_valasz) {
                $rossz_valasz = mysqli_real_escape_string($conn, $rossz_valasz);
                $update_wrong_answer_query = "UPDATE answers SET a_text = '$rossz_valasz' WHERE question_id = $q_id AND is_good = false AND a_id = $a_id";
                mysqli_query($conn, $update_wrong_answer_query);
            }
        }
    }

    // Kapcsolat bezárása
    mysqli_close($conn);

    header("Location: ../aloldal/teacher.php");
    exit();
} else {
    echo "Hiba történt a módosítás közben!";
    exit();
}
echo '</body>
        </html>';
?>