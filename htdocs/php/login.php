<?php
require("../php/repeat.php");
page_start();
echo'<!DOCTYPE html>
<html>
<head>
    <title>Bejelentkezés</title>';
    css();
echo '</head>
<body>';
$conn = mysqli_connect('localhost', 'root', '') or die("Hibás csatlakozás!");

mysqli_query($conn, "SET NAMES UTF8");
mysqli_query($conn, "SET character_set_results=utf8");
mysqli_set_charset($conn, 'utf8');

if(isset($_POST['login'], $_POST['username'], $_POST['password'])){
    if (mysqli_select_db($conn, 'moodle_tests')) {
        $name = trim($_POST['username']);
        $psw = trim($_POST['password']);
        
        if(empty($name) || empty($psw)){
            echo "Hiányzó név vagy jelszó!";
        } else {
            // megnézni hogy van-e ilyen user és ha van akkor eggyezik-e a jelszó
            $sql_pasw = "SELECT `f_id`, `passw`, `role` FROM `users` WHERE `user_name`='$name'";
            $result = mysqli_query($conn, $sql_pasw);

            if($result){
                $row = mysqli_fetch_assoc($result);

                if($row){
                    $hashed_psw = $row['passw'];

                    if(password_verify($psw, $hashed_psw)){
                        $_SESSION['user-name']=$name;
                        $_SESSION['user-id']=$row['f_id'];
                        $_SESSION['role']=$row['role'];
                        $sql_pasw = "UPDATE `users` SET `is_login`=true WHERE `f_id`=".$row['f_id'].";";
                        $result = mysqli_query($conn, $sql_pasw);

                        echo "<br>Sikeres bejelentkezés! <br>";
                        udvozol();
                    } else {
                        echo "Helytelen jelszó!";
                    }
                } else {
                    echo "Nincs ilyen felhasználó!";
                }
            } else {
                echo "Hiba a lekérdezés készítésekor!";
            }
        }
    } else {
        die('Nem sikerült csatlakozni az adatbázishoz.');
    }
}
else {
    echo "Hiányzó adat!";
}

mysqli_close($conn);

echo '</body>
        </html>';
?>
