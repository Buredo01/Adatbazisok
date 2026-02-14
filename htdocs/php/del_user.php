<?php
    require("../php/repeat.php");
    page_start();
    echo'<!DOCTYPE html>
        <html>
        <head>
            <title>Felhasználó törlése</title>';
            css();
        echo '</head>
        <body>';
    if(isset($_SESSION) && role($_SESSION["user-id"], "Admin")){
        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
        mysqli_query($conn, "SET NAMES UTF8");
        mysqli_set_charset($conn, 'utf8');

        $user_id = $_POST['user_id'];

        // Ellenőrizd, hogy a kiválasztott user létezik az adatbázisban
        $check_query = "SELECT f_id FROM users WHERE f_id = $user_id";
        $result = mysqli_query($conn, $check_query);
        if (mysqli_num_rows($result) > 0) {
            $check_f = "SELECT filled_id FROM filled WHERE who=$user_id";
            $result_f = mysqli_query($conn, $check_f);

            if (mysqli_num_rows($result_f) > 0) {
                while ($row_f = mysqli_fetch_assoc($result_f)) {
                    $filled_id = $row_f['filled_id'];
                    delete_filled($conn, $filled_id);
                }
            }


            $check_t = "SELECT t_id FROM tests WHERE creator=$user_id";
            $result_t = mysqli_query($conn, $check_t);

            if (mysqli_num_rows($result_t) > 0) {
                while ($row_t = mysqli_fetch_assoc($result_t)) {
                    $test_id = $row_t['t_id'];
                    delete_test($conn, $test_id);
                }
            }

            $check_u = "DELETE FROM users WHERE f_id=$user_id";
            $result_u = mysqli_query($conn, $check_u);

            if($result_u){
                echo "A felhazsnáló sikeresen törölve lett.";
            }
            else{
                echo "A felhazsnáló törölése közben hiba történt!";
            }
        }
        else{
            echo "Nincs ilyen felhazsnáló.";
        }
    }
    echo '</body>
    </html>';
?>