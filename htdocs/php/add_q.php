<?php
require("../php/repeat.php");
page_start();
echo'<!DOCTYPE html>
<html>
<head>
    <title>Kérdés hozzáadás</title>';
    css();
echo '</head>
<body>';
if (isset($_SESSION['user-id']) && (role($_SESSION["user-id"], "Admin") || role($_SESSION["user-id"], "Tanár"))) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Ellenőrizd, hogy a szükséges adatok meg vannak-e adva
        if (isset($_SESSION['test-id']) && isset($_POST['kerdes']) && isset($_POST['jov']) && isset($_POST['rosszvalasz']) && isset($_POST['pont'])) {
            $test_id = $_SESSION['test-id'];
            $kerdes = $_POST['kerdes'];
            $jo_valasz = $_POST['jov'];
            $rossz_valaszok = $_POST['rosszvalasz'];
            $pont = $_POST['pont'];

            // Ellenőrizd, hogy az adatok üresek-e
            if (!empty($test_id) && !empty($kerdes) && !empty($jo_valasz) && !empty($rossz_valaszok) && !empty($pont)) {
                // Csatlakozás az adatbázishoz
                $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
                mysqli_query($conn, "SET NAMES UTF8");
                mysqli_set_charset($conn, 'utf8');

                $add_q = "INSERT INTO questions (q_text, tq_id, points) VALUES ('$kerdes','$test_id', '$pont')";
                $result_q = mysqli_query($conn, $add_q) or die('Hibás kérdés hozzáadásánál');

                if ($result_q) {
                    $question_id = mysqli_insert_id($conn);

                    // Jó válasz hozzáadása az answers táblához
                    $sql_good = "INSERT INTO answers (question_id, a_text, is_good) VALUES ('$question_id', '$jo_valasz', 1)";
                    $result_good = mysqli_query($conn, $sql_good) or die('Hiba a jó válasz hozzáadásánál');

                    if ($result_good) {
                        // Rossz válaszok hozzáadása az answers táblához
                        foreach ($rossz_valaszok as $rossz_valasz) {
                            $rossz_valasz = mysqli_real_escape_string($conn, $rossz_valasz);
                            $insert_rossz_valasz = "INSERT INTO answers (question_id, a_text, is_good) VALUES ('$question_id', '$rossz_valasz', 0)";
                            $result_rossz_valasz = mysqli_query($conn, $insert_rossz_valasz) or die('Hibás rossz válasz hozzáadás: ' . mysqli_error($conn));

                            if (!$result_rossz_valasz) {
                                // Hibakezelés, például visszavonás
                                echo 'Hiba történt a rossz válasz hozzáadása során.';
                                // Kérdés törlése
                                delete_question($conn, $question_id);
                                die();
                            }
                        }
                        // Sikeres adatok hozzáadása esetén
                        echo 'A kérdés sikeresen hozzá lett adva.';
                    } else {
                        // Hibakezelés, például visszavonás
                        echo 'Hiba történt a jó válasz hozzáadása során.';
                        // Visszavonás
                        delete_question($conn, $question_id);
                        die();
                    }
                } else {
                    echo 'Hiba történt a kérdés hozzáadása során.';
                }

                mysqli_close($conn);
                
            } else {
                echo 'Mindenhova adj meg valós értéket';
            }
        } else {
            echo 'Hiányzó adatok.';
        }
    } else {
        echo 'Hibás kérési módszer.';
    }
} else {
    echo 'Nincs jogosultságod hozzáférni ehhez az oldalhoz.';
}
echo '</body>
        </html>';
?>