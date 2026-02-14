<?php
require("../php/repeat.php");
page_start();
echo '
    <!DOCTYPE html>
    <html>
    <head>
              <title>Főoldal</title>';
              css();
    echo'</head>
    <body>';
    if(isset($_SESSION["teszt-id"])){
        $test_id=$_SESSION["teszt-id"];
        // csatlakozás az adatbázishoz
        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
        mysqli_set_charset($conn, 'utf8');

        if(isset($_SESSION['user-id'])){
            $user_id=$_SESSION['user-id'];
            //letárolom a teszt elkezdését
            $hanyadik = "SELECT COUNT(filled_id) FROM filled WHERE who=".$user_id." AND `which`= $test_id;";
                    $hanyadik_result = mysqli_query($conn, $hanyadik) or die('Hibás utasítás!');
                    $hanyadik_row = mysqli_fetch_row($hanyadik_result);
                    $hanyadik_res = $hanyadik_row[0] + 1;

                    $today = date('Y-m-d h:i:s');

                    $sql = "INSERT INTO filled (`who`, `which`, `f_number`, `f_date`, `score`) VALUES ('$user_id','$test_id','$hanyadik_res','$today','0')";
                    $res = mysqli_query($conn, $sql) or die('Hibás utasítás!');
                    $_SESSION['filled-id'] = mysqli_insert_id($conn);
        }
        // lekérdezzük a teszteket és a kérdéseket a táblából
        $sql ="SELECT `t_name`, questions.q_text, questions.q_id FROM `tests`, `questions` WHERE `t_id`=$test_id AND questions.tq_id = t_id;";
        $res = mysqli_query($conn, $sql) or die('Hibás utasítás!'); // végrehajtjuk az SQL utasítást

        echo '<h1>Teszt Kitöltés</h1>';
        echo '<form method="POST" action="../php/fill.php">';
        $kerdes_szam= 1;
        while ($current_row = mysqli_fetch_assoc($res)) { // most asszociatív tömbként kezeljük a sorokat
            echo "<div><p>".$kerdes_szam.". ".$current_row['q_text']."</p>";
                // lekérdezzük a válaszokat
                $answ = "SELECT `a_id`, `a_text` FROM `answers` WHERE `question_id`= ".$current_row['q_id'].";";
                $answ_res = mysqli_query($conn, $answ) or die('Hibás utasítás!'); // végrehajtjuk az SQL utasítást

                echo'<input class="kerdes" type="radio" id="nincs_'.$current_row['q_id'].'" name="answers_'.$current_row['q_id'].'" value="nincs_'.$current_row['q_id'].'" checked="true">
                <labelfor="nincs_'.$current_row['q_id'].'"> Nincs válasz </label>';

                while ($current_answ = mysqli_fetch_assoc($answ_res)) { // most asszociatív tömbként kezeljük a sorokat
                    echo'<input class="kerdes" type="radio" id="'.$current_answ['a_id'].'" name="answers_'.$current_row['q_id'].'" value="'.$current_answ['a_id'].'">
                    <label for="'.$current_answ['a_id'].'"> '.$current_answ['a_text'].' </label>';
                }
                echo'</div> ';
            $kerdes_szam++;
        }
            if(isset($_SESSION['user-id'])){
                echo '  <input type="submit" name="submit" value="Beküldés">';
            }
            else{
                echo 'A kitöltéshez jelentkezz be!';
            }
    }
echo '</form>';
echo '</table>';
echo '</body>';
mysqli_free_result($res); // felszabadítjuk a lefoglalt memóriát
mysqli_close($conn);
?>
