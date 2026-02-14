<?php
require("php/repeat.php");

session_start();
$_SESSION['index'] = true;

page_start();
echo '
    <!DOCTYPE html>
    <html>
    <head>
              <title>Főoldal</title>';
              css();
    echo'</head>
    <body>';
echo '<h1>Tesztek</h1>'; // főcím kiíratása

// csatlakozás az adatbázishoz
$conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");

// a karakterek helyes megjelenítése miatt be kell állítani a karakterkódolást!
mysqli_set_charset($conn, 'utf8');

// lekérdezzük a teszteket a táblából
$sql = "SELECT `t_id`,`t_name`,`c_date`, user_name,`min_point` FROM `tests`, users WHERE `creator`=users.f_id;";
$res = mysqli_query($conn, $sql) or die('Hibás utasítás!'); // végrehajtjuk az SQL utasítást

// html táblázatként íratjuk ki;
echo '<table border="1">';
echo '<tr>'; // táblázat fejléce
echo '<th>Név</th>';
echo '<th>Dátum</th>';
echo '<th>Készítő</th>';
echo '<th>Minimum pont</th>';
echo '<th>Kitöltött (✔/x)</th>';
echo '<th>Kitöltés</th>';
echo '</tr>';

// a táblázat sorai
while ($current_row = mysqli_fetch_assoc($res)) { // most asszociatív tömbként kezeljük a sorokat
    echo '<tr>';
    echo '<td>' . $current_row["t_name"] . '</td>';
    echo '<td>' . $current_row["c_date"] . '</td>';
    echo '<td>' . $current_row["user_name"] . '</td>';
    echo '<td>' . $current_row["min_point"] . '</td>';
    if(isset($_SESSION['user-id'])){
        $check_filled_sql = "SELECT `score` FROM `filled`, tests WHERE who='".$_SESSION['user-id']."' AND filled.which= ".$current_row["t_id"].";";
        $res_check_filled = mysqli_query($conn, $check_filled_sql) or die('Hibás utasítás!'); // végrehajtjuk az SQL utasítást

        if ($res_check_filled->num_rows > 0) { // ha kitöltötte már ezt a tesztet
            echo '<td> ✔ </td>';
        }else{
            echo '<td> x </td>';
        }
    }
    else{
        echo'<td>Jelentkezz be a megjelenítéshez!</td>';
    }
    echo '<td> 
        <form method="POST">
            <input type="hidden" name="teszt_id" value="' . $current_row["t_id"] . '">
            <input type="submit" name="kitolt" value="Kitöltés">
        </form>
    </td>';
    echo '</tr>';
}

echo '</table>';
echo '</body>
</html>';
if(isset($_POST['kitolt'])){
    session_start();
    $_SESSION['teszt-id'] = $_POST['teszt_id'];
    header("Location: /aloldal/kitoltes.php");
    exit;
}


mysqli_free_result($res); // felszabadítjuk a lefoglalt memóriát
mysqli_close($conn);
?>
