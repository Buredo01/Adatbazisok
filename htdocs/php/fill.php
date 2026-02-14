<?php
    require("../php/repeat.php");
    page_start();
    echo'<!DOCTYPE html>
    <html>
    <head>
        <title>Kitöltés</title>';
        css();
    echo '</head>
    <body>';
    if(isset($_POST['submit']) && isset($_SESSION['user-id'])){
        // Kapcsolódás az adatbázishoz
        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");

        // A karakterek helyes megjelenítése miatt be kell állítani a karakterkódolást
        mysqli_query($conn, "SET NAMES UTF8");
        mysqli_query($conn, "SET character_set_results=utf8");
        mysqli_set_charset($conn, 'utf8');

        $teszt_id = $_SESSION['teszt-id'];
        $user_id = $_SESSION['user-id'];

        // Végig kell menni a válaszokon amiket adott és meg kell nézni, hogy helyes-e
        $kerdes_idk = "SELECT q_id, points FROM questions WHERE tq_id=$teszt_id";
        $result = mysqli_query($conn, $kerdes_idk) or die('Hibás utasítás!');

        $osszeg = 0;
        $answ_id = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $q_id = $row['q_id'];
            $selected_radio = $_POST['answers_' . $q_id];

            if ($selected_radio != "nincs_" . $q_id) {
                $good = "SELECT is_good FROM answers WHERE a_id=$selected_radio";
                $good_res = mysqli_query($conn, $good) or die('Hibás utasítás!');

                $answ_id[] = $selected_radio;
                $good_row = mysqli_fetch_assoc($good_res);

                if ($good_row['is_good'] == 1) {
                $osszeg += $row['points'];
                }
            }
        }

        $sql = "UPDATE filled SET score=".$osszeg." WHERE filled_id=".$_SESSION['filled-id'].";";
        $res = mysqli_query($conn, $sql) or die('Hibás utasítás!');

        if ($res) {
            for ($x = 0; $x < count($answ_id); $x++) {
                $sql = "INSERT INTO answered_questions (`aq_id`, `v_id`) VALUES ('".$_SESSION['filled-id']."','$answ_id[$x]')";
                $res = mysqli_query($conn, $sql) or die('Hibás utasítás!');

                if (!$res) {
                echo "Hiba a válaszok hozzáadásánál!";
                }
            }
        }
        header("Location: ../index.php");
        exit;
    } else {
        echo "Hiba!";
    }
    mysqli_close($conn);
    echo '</body>
    </html>';
?>