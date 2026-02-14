<?php
require("../php/repeat.php");
page_start();

echo '
<!DOCTYPE html>
<html>
<head>
    <title>Registrtráció</title>';
    css();
echo '</head>
<body>';

$conn = mysqli_connect('localhost', 'root', '') or die("Hibás csatlakozás!");

mysqli_query($conn, "SET NAMES UTF8");
mysqli_query($conn, "SET character_set_results=utf8");
mysqli_set_charset($conn, 'utf8');

if (isset($_POST['regist'], $_POST['new-name'], $_POST['new-user-name'], $_POST['new-password'], $_POST['new-password-again'], $_POST['new-email'], $_POST['new-email-again'])) {
    if (mysqli_select_db($conn, 'moodle_tests')) {
        $name = trim($_POST['new-name']);
        $user_name = trim($_POST['new-user-name']);
        $psw = trim($_POST['new-password']);
        $psw_again = trim($_POST['new-password-again']);
        $email = trim($_POST['new-email']);
        $email_again = trim($_POST['new-email-again']);

        if (empty($name) || empty($user_name) || empty($psw) || empty($psw_again) || empty($email) || empty($email_again)) {
            echo "Hiányzó adat!";
        } else {
            // megnézni hogy van-e már ilyen user-name
            $sql_name = "SELECT f_id FROM `users` WHERE `user_name`='$user_name'";
            $result_name = mysqli_query($conn, $sql_name);

            if (!$result_name || mysqli_num_rows($result_name) == 0) {
                // Megnézem, hogy van-e már ilyen email az adatbázisban
                $sql_email = "SELECT f_id FROM `users` WHERE `email`='$email'";
                $result_email = mysqli_query($conn, $sql_email);

                if (!$result_email || mysqli_num_rows($result_email) == 0) {
                    if ($email == $email_again) {
                        if ($psw == $psw_again) {
                            $pass = password_hash($psw, PASSWORD_DEFAULT);

                            $new_user = "INSERT INTO `users`(`name`, `passw`, `email`, `user_name`) VALUES ('$name','$pass','$email','$user_name')";
                            $result_user = mysqli_query($conn, $new_user);

                            if ($result_user) {
                                echo "Sikeres regisztráció!";
                                header("Location: ../aloldal/bejelentkezes.php");
                            } else {
                                echo "Gond lépett föl a regisztráció közben!";
                            }
                        } else {
                            echo "Nem egyezik a két jelszó";
                        }
                    } else {
                        echo "Nem egyezik meg a két email!";
                    }
                } else {
                    echo "Már van ilyen email!";
                }
            } else {
                echo "Már van ilyen felhasználó!";
            }
        }
    } else {
        die('Nem sikerült csatlakozni az adatbázishoz.');
    }
} else {
    echo "Hiányzó adat!";
}
echo '</body>
        </html>';
mysqli_close($conn);
?>
