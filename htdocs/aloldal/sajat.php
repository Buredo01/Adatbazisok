<?php
require("../php/repeat.php");
page_start();

echo '
    <!DOCTYPE html>
    <html>
    <head>
              <title>Kitöltött Tesztek</title>';
        css();
    echo'</head>
    <body>';

echo '<h1>Kitöltött Tesztek</h1>';

// Ellenőrizd, hogy a felhasználó be van-e jelentkezve

if (!isset($_SESSION['user-id'])) {
    echo 'A felhasználónak be kell jelentkeznie a tesztek megtekintéséhez.';
} else {
    // Csatlakozás az adatbázishoz
    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");

    // A karakterek helyes megjelenítése miatt be kell állítani a karakterkódolást
    mysqli_set_charset($conn, 'utf8');

    // A bejelentkezett felhasználó nevét használjuk a lekérdezésben
    $user_id = $_SESSION['user-id'];

    echo '<form method="POST" action="">';
    echo '<label for="testSelect">Válassza ki a tesztet:</label>';
    echo '<select name="selectedTest" id="testSelect">';
    
    $sql_tests = "SELECT DISTINCT t_id, t_name FROM filled, tests WHERE filled.which=tests.t_id AND who=".$_SESSION['user-id'].";";
    $res_tests = mysqli_query($conn, $sql_tests) or die('Hibás utasítás!');
    
    while ($test_row = mysqli_fetch_assoc($res_tests)) {
        echo '<option value="' . $test_row["t_id"] . '">' . $test_row["t_name"] . '</option>';
    }
    
    echo '</select>';
    echo '<input type="submit" name="submitTest" value="Teszt kiválasztása">';
    echo '</form>';

    echo '<table border="1">';
    echo '<tr>';
    echo '<th>Teszt név</th>';
    echo '<th>Kitöltés dátuma</th>';
    echo '<th>Minimum pont</th>';
    echo '<th>Hanyadik kitöltés</th>';
    echo '<th>Elért pont</th>';
    echo '<th>Sikeresség</th>';
    echo '<th>Válaszok megnézése</th>';
    echo '</tr>';

    // Teszt kiválasztása és kilistázása
    if (isset($_POST['submitTest'])) {
        $selectedTestId = $_POST['selectedTest'];

        $sql_fil = "SELECT filled.`filled_id`, tests.t_name, filled.`f_date`,tests.min_point, filled.`f_number`, filled.`score`, users.name FROM `filled`, tests, users WHERE `who`=".$user_id." AND which=".$selectedTestId." AND which=tests.t_id AND who=f_id ORDER BY f_date DESC;";
        $res_fil = mysqli_query($conn, $sql_fil) or die('Hibás utasítás!');

        while ($current_row = mysqli_fetch_assoc($res_fil)) {
            echo '<tr>';
            echo '<td>' . $current_row["t_name"] . '</td>';
            echo '<td>' . $current_row["f_date"] . '</td>';
            echo '<td>' . $current_row["min_point"] . '</td>';
            echo '<td>' . $current_row["f_number"] . '</td>';
            echo '<td>' . $current_row["score"] . '</td>';
            if($current_row["score"]>=$current_row["min_point"]){
                echo '<td>Megfelelt</td>';
            }
            else{
                echo '<td>Nem felelt meg</td>';
            }
            echo '<td>
                    <button name="megnez" onclick="megnez('. $current_row["filled_id"] .')">Válaszok megtekintése</button>
                </td>';           
            echo '</tr>';
        }
        mysqli_free_result($res_fil);
    }else{
        $sql = "SELECT filled.`filled_id`, tests.t_name, filled.`f_date`,tests.min_point, filled.`f_number`, filled.`score` FROM `filled`, tests WHERE `who`=".$user_id." AND which=tests.t_id ORDER BY f_date DESC;";
        $res = mysqli_query($conn, $sql) or die('Hibás utasítás!');
    
        while ($current_row = mysqli_fetch_assoc($res)) {
            echo '<tr>';
            echo '<td>' . $current_row["t_name"] . '</td>';
            echo '<td>' . $current_row["f_date"] . '</td>';
            echo '<td>' . $current_row["min_point"] . '</td>';
            echo '<td>' . $current_row["f_number"] . '</td>';
            echo '<td>' . $current_row["score"] . '</td>';
            if($current_row["score"]>=$current_row["min_point"]){
                echo '<td>Megfelelt</td>';
            }
            else{
                echo '<td>Nem felelt meg</td>';
            }
            echo '<td>
                    <button name="megnez" onclick="megnez('. $current_row["filled_id"] .')">Válaszok megtekintése</button>
                </td>';           
            echo '</tr>';
        }
        mysqli_free_result($res);
    }
    echo '</table>';
    mysqli_close($conn);

    
  echo '</body>
  </html>';
}
?>
<script type="text/javascript">
    function megnez(id) {
        window.location.href = "answers.php?id=" + id;
    }

</script>