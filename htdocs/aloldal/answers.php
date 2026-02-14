<?php
require("../php/repeat.php");
page_start();


echo '
    <!DOCTYPE html>
    <html>
    <head>
              <title>Válaszok Megtekintése</title>';
        css();
    echo'</head>
    <body>';

// csatlakozás az adatbázishoz
$conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
mysqli_set_charset($conn, 'utf8');


$filled_id = $_GET['id'];
$_SESSION['filled-id'] = $filled_id;

// lekérdezzük a teszteket és a kérdéseket a táblából
$sql ="SELECT tests.t_name, q_id, q_text FROM `filled`, tests, questions WHERE `filled_id`=$filled_id AND which=tests.t_id AND tests.t_id=questions.tq_id;";
$res = mysqli_query($conn, $sql) or die('Hibás utasítás!'); // végrehajtjuk az SQL utasítást

echo '<h1> Teszt név </h1>'; // főcím kiíratása

$kerdes_szam=1;
while ($current_row = mysqli_fetch_assoc($res)) { // most asszociatív tömbként kezeljük a sorokat
    echo "<p>".$kerdes_szam.". ".$current_row['q_text']."</p>";

        // lekérdezzük a felhasználó által adott választ
        $answ = "SELECT `a_text` FROM `answers`, answered_questions WHERE `question_id`= ".$current_row['q_id']." AND aq_id=$filled_id AND v_id=a_id;        ";
        $answ_res = mysqli_query($conn, $answ) or die('Hibás utasítás!');

        //lekérdezem a helyes választ
        $good = "SELECT `a_text` FROM `answers` WHERE `question_id`= ".$current_row['q_id']." AND is_good=1;";
        $good_res = mysqli_query($conn, $good) or die('Hibás utasítás!');
        $good_row = mysqli_fetch_assoc($good_res);

        if($answ_row = mysqli_fetch_assoc($answ_res)){
            echo "<p>Az általad adott válasz: ".$answ_row['a_text']."</p>";
            
            if($answ_row['a_text']!=$good_row['a_text']){
                echo "<p>A helyes válasz: ".$good_row['a_text']."</p>";
            }
            
        }else{
            echo "Nem adtál meg választ!";
            echo "<p>A helyes válasz: ".$good_row['a_text']."</p>";
        }


    $kerdes_szam++;
}

mysqli_free_result($res); // felszabadítjuk a lefoglalt memóriát
mysqli_close($conn);

echo '</body>
</html>';
?>
