<?php
require("../php/repeat.php");
page_start();
echo '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Kérdés hozzáadás</title>';
        css();
    echo '</head>
    <body>';
if (isset($_SESSION) && (role($_SESSION["user-id"], "Admin") || role($_SESSION["user-id"], "Tanár"))) {
    
    echo'<h2>Kérdés hozzáadás</h2>';

        
    $_SESSION['test-id'] = $_GET['id'];

    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
    mysqli_query($conn, "SET NAMES UTF8");
    mysqli_set_charset($conn, 'utf8');

    if (mysqli_select_db($conn, 'moodle_tests')) { // ha sikeres az adatbázis kiválasztása

        echo '<form method="POST" action="../php/add_q.php">';
        echo '<table>';
        // Kérdések hozzáadása
        echo '<tr><td>Kérdés szövege:</td> <td><input type="text" name="kerdes"/></td></tr>'; // Kérdés hozzáadása beviteli mező (tömb)
        echo '<tr><td>Jó válasz:</td> <td><input type="text" name="jov"/></td></tr>';
        echo '<tr><td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[]"/></td></tr>';
        echo '<tr><td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[]"/></td></tr>';
        echo '<tr><td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[]"/></td></tr>';
        echo '<tr><td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[]"/></td></tr>';
        echo '<tr><td>Pont:</td> <td><input type="text" name="pont"/></td></tr>';
        echo '<tr><td></td> <td><input type="submit" value="Mentés"/></td></tr>'; // "Mentés" gomb
        echo '</table>';
        echo '</form>';
        mysqli_close($conn);

    } else { // nem sikerült csatlakozni az adatbázishoz
        die('Nem sikerült csatlakozni az adatbázishoz.');
    }
}
echo '</body>
</html>';
?>
