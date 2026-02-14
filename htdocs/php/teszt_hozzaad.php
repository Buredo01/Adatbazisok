<?php
// Jegyzet: "repeat.php" fájlra való hivatkozás
require("../php/repeat.php");
page_start();
echo'
<!DOCTYPE html>
<html>
<head>
    <title>Teszt Létrehozás</title>';
    css();
echo '</head>
<body>';

// Kapcsolódás az adatbázishoz
$conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");

// A karakterek helyes megjelenítése miatt be kell állítani a karakterkódolást
mysqli_query($conn, "SET NAMES UTF8");
mysqli_query($conn, "SET character_set_results=utf8");
mysqli_set_charset($conn, 'utf8');

// Ellenőrizzük, hogy a szükséges adatokat megadták-e
if (
    isset($_POST['teszt_nev'], $_POST['pont'], $_POST['jov'], $_POST['kerdes'], $_POST['rosszvalasz'], $_POST['min_pont']) &&
    !empty($_POST['teszt_nev']) &&
    !empty($_POST['pont']) &&
    !empty($_POST['jov']) &&
    !empty($_POST['kerdes']) &&
    !empty($_POST['rosszvalasz']) &&
    !empty($_POST['min_pont'])
) {
    // Felhasználói bevitel feldolgozása
    $teszt_nev = mysqli_real_escape_string($conn, $_POST['teszt_nev']);
    $aktualisDatum = date('Y-m-d h:i:s');
    $user = $_SESSION['user-id'];
    $minimum_pont = $_POST['min_pont'];

    // Az adatok beszúrása az adatbázisba (prepared statement)
    $sql = "INSERT INTO tests (t_name, c_date, creator, min_point) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssii", $teszt_nev, $aktualisDatum, $user, $minimum_pont);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        // Jegyzet: Teszt id
        $last_test_id = mysqli_insert_id($conn);

        // Hozzáadjuk a kérdéseket
        $volt = false; // Jó válasz volt-e
        foreach ($_POST['kerdes'] as $index => $kerdes_text) {
            $kerdes_text = mysqli_real_escape_string($conn, $kerdes_text); // SQL injekció elleni védelem
            $points = $_POST['pont'][$index];

            if (!empty($kerdes_text) && !empty($last_test_id) && !empty($points)) {
                // Kérdés hozzáadása (prepared statement)
                $sql_kerdes = "INSERT INTO questions (q_text, tq_id, points) VALUES (?, ?, ?)";
                $stmt_kerdes = mysqli_prepare($conn, $sql_kerdes);
                mysqli_stmt_bind_param($stmt_kerdes, "sii", $kerdes_text, $last_test_id, $points);
                $result_kerdes = mysqli_stmt_execute($stmt_kerdes);

                if ($result_kerdes) {
                    // Kérdés id
                    $last_question_id = mysqli_insert_id($conn);
                    $jovlasz = $_POST['jov'][$index];

                    if (!empty($jovlasz) && !empty($last_question_id)) {
                        // Jó válasz hozzáadása (prepared statement)
                        $sql_good = "INSERT INTO `answers`(`question_id`, `a_text`, `is_good`) VALUES (?, ?, '1')";
                        $stmt_good = mysqli_prepare($conn, $sql_good);
                        mysqli_stmt_bind_param($stmt_good, "ss", $last_question_id, $jovlasz);
                        $result_good = mysqli_stmt_execute($stmt_good);

                        if (!$result_good) {
                            echo "Hiba történt a jó válasz hozzáadásakor !";
                            $volt = true;
                        }
                    } else {
                        echo "Nem adtál meg jó választ!";
                        $volt = true;
                    }

                    // Rossz válaszok
                    $rosszValaszokArr = $_POST['rosszvalasz'][$index];
                    foreach ($rosszValaszokArr as $rossz_valasz) {
                        $rossz_valasz = mysqli_real_escape_string($conn, $rossz_valasz);
                        if (!empty($rossz_valasz)) {
                            $sql_wrong = "INSERT INTO `answers`(`question_id`, `a_text`) VALUES (?, ?)";
                            $stmt_wrong = mysqli_prepare($conn, $sql_wrong);
                            mysqli_stmt_bind_param($stmt_wrong, "ss", $last_question_id, $rossz_valasz);
                            $result_wrong = mysqli_stmt_execute($stmt_wrong);

                            if (!$result_wrong) {
                                echo "Hiba történt a rossz válasz hozzáadásakor !";
                                $volt = true;
                            }
                        }
                    }
                } else {
                    echo "Hiba történt a kérdés hozzáadásakor !";
                    $volt = true;
                }
            } else {
                echo "Hiányzó adatok a kérdés hozzáadásához!";
                $volt = true;
            }
        }

        if (!$volt) {
            header("Location: ../aloldal/teacher.php");
            exit;
        } else {
            // Jegyzet: Ha hiba volt, akkor töröljük a tesztet
            if (!empty($last_test_id)) {
                delete_test($conn, $last_test_id);
            }
        }
    } else {
        echo "Hiba történt a teszt hozzáadásakor !";
        // Jegyzet: Ha hiba volt, akkor töröljük a tesztet
        if (!empty($last_test_id)) {
            delete_test($conn, $last_test_id);
        }
    }
} else {
    echo "Hiányzó adatok a teszt hozzáadásához.";
}

mysqli_close($conn);
echo '</body>
        </html>';
?>
