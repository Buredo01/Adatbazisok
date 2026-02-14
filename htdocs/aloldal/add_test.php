<?php
require("../php/repeat.php");
page_start();
echo '
<!DOCTYPE html>
<html>
<head>
        <title>Teszt létrehozás</title>';
    css();
echo'</head>
<body>';
if(isset($_SESSION['user-id']) && (role($_SESSION['user-id'], "Tanar") || role($_SESSION['user-id'], "Admin"))){
     
    echo '<h1>Teszt létrehozás</h1>'; // főcím kiíratása
    // Kapcsolódás az adatbázishoz
    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");

    // A karakterek helyes megjelenítése miatt be kell állítani a karakterkódolást
    mysqli_query($conn, "SET NAMES UTF8");
    mysqli_query($conn, "SET character_set_results=utf8");
    mysqli_set_charset($conn, 'utf8');

    if (mysqli_select_db($conn, 'moodle_tests')) { // ha sikeres az adatbázis kiválasztása

        //Teszt létrehozása 
        echo '<form method="POST" action="../php/teszt_hozzaad.php" class="add_test_class">';
        echo '<table>';
        echo '<tr><th colspan="8">Teszt adatok</th></tr>';
        echo '<tr><td colspan="2">Tesztnév:</td> <td colspan="2"><input type="text" name="teszt_nev"/></td>';
        echo '<td colspan="2">Minimum pont:</td> <td colspan="2"><input type="text" name="min_pont"/></td></tr>';

        // Kérdések hozzáadása
        echo '<tr><th colspan="8">Kérdés adatok</th></tr>';
        echo '<tr><td>Kérdés szövege:</td> <td><input type="text" name="kerdes[]"/></td>'; // Kérdés hozzáadása beviteli mező (tömb)
        echo '<td>Pont:</td> <td><input type="text" name="pont[]"/></td>';
        echo '<td>Jó válasz:</td> <td><input type="text" name="jov[]"/></td></tr>';
        echo '<tr><td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[0][]"/></td>';
        echo '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[0][]"/></td>';
        echo '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[0][]"/></td>';
        echo '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[0][]"/></td></tr>';  
        echo '<tr class="gombok"><td colspan="4"><input type="button" value="Plusz kérdés" onclick="addQuestion()"/></td>'; // "Hozzáad" gomb
        echo '<td colspan="4"><input type="submit" value="Mentés"/></td></tr>'; // "Mentés" gomb
        echo '</table>';

        echo '</form>';

    } else { // nem sikerült csatlakozni az adatbázishoz
        die('Nem sikerült csatlakozni az adatbázishoz.');
    }

    mysqli_close($conn);
}
echo '</body>
</html>';
?>
<script type="text/javascript">
    var questionIndex = 1;

    function addQuestion() {
        var tr = document.createElement("tr");
        tr.innerHTML =
            '<td>Kérdés hozzáadása:</td> <td><input type="text" name="kerdes[]"/></td>' +
            '<td>Pont:</td> <td><input type="text" name="pont[]"/></td>'+
            '<td>Jó válasz:</td> <td><input type="text" name="jov[]"/></td>';
        document.querySelector("table").appendChild(tr);

        var tr2 = document.createElement("tr");
        tr2.innerHTML =
            '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[' + questionIndex + '][]"/></td>' +
            '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[' + questionIndex + '][]"/></td>' +
            '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[' + questionIndex + '][]"/></td>' +
            '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[' + questionIndex + '][]"/></td>';
        document.querySelector("table").appendChild(tr2);
        questionIndex++;
    }
</script>
