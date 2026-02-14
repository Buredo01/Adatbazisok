<?php
    require("../php/repeat.php");
    echo'<!DOCTYPE html>
    <html>
    <head>
        <title>Kérdés hozzáadás</title>';
        css();
    echo '</head>
    <body>';
    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
    mysqli_set_charset($conn, 'utf8');

    $q_id = $_GET['id'];
    delete_question($conn, $q_id);

    $sql ="SELECT q_id FROM  questions WHERE questions.q_id=".$q_id.";";
    $res = mysqli_query($conn, $sql) or die('Hibás utasítás!'); // végrehajtjuk az SQL utasítást

    if($res){
        echo "Sikeres törlés!";
        header("Location: ../aloldal/modify_test.php");
    }
    echo '</body>
    </html>';
?>