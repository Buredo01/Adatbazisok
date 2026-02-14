<?php
require("../php/repeat.php");
    page_start();
        echo '
        <!DOCTYPE html>
        <html>
        <head>';
            ?>
            <script type="text/javascript">
            function deleteQuestion(id) {
                window.location.href = "../php/delete_question.php?id=" + id;
            }

            function addQuestion(id) {
                window.location.href = "../aloldal/add_question.php?id=" + id;
            }
            </script>
            <?php
        echo '<title>Teszt Módosítás</title>';
        css();
        echo'</head>
        <body>';
if (isset($_SESSION['user-id']) && (role($_SESSION["user-id"], "Admin") || role($_SESSION["user-id"], "Tanar"))) {
    echo'<h2>Teszt Módosítás</h2>';

    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
    mysqli_query($conn, "SET NAMES UTF8");
    mysqli_set_charset($conn, 'utf8');

    echo '<form method="POST">
            <label for="test_select">Válassz egy tesztet a módosításhoz:</label>
            <select name="test_id" id="test_select">';

    if (role($_SESSION["user-id"], "Admin")) {
        $test_query = "SELECT t_id, t_name FROM tests";
        $test_result = mysqli_query($conn, $test_query);
    } else {
        $test_query = "SELECT t_id, t_name FROM tests WHERE creator=" . $_SESSION['user-id'] . ";";
        $test_result = mysqli_query($conn, $test_query);
    }
    while ($row = mysqli_fetch_assoc($test_result)) {
        echo "<option value='" . $row['t_id'] . "'>" . $row['t_name'] . "</option>";
    }
    echo '</select>
            <input type="submit" name="mod_test" value="Módosítás">
        </form>';

    if (isset($_POST['mod_test']) && isset($_POST['test_id'])) {
        $test_id = $_POST['test_id'];

        // Ellenőrizd, hogy a kiválasztott teszt létezik az adatbázisban
        $check_query = "SELECT t_id FROM tests WHERE t_id = $test_id";
        $result = mysqli_query($conn, $check_query);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION["teszt-id"] = $test_id;

            $test_mod = "SELECT t_name, min_point FROM tests WHERE t_id = $test_id";
            $result_test = mysqli_query($conn, $test_mod);

            if ($result_test) {
                // Teszt szerkesztése
                $test_data = mysqli_fetch_assoc($result_test);
                echo '<form method="POST" action="../php/modify.php">';
                echo '<table>';
                echo '<tr><td colspan="2">Tesztnév:</td> <td colspan="2"><input type="text" name="teszt_nev" value="' . $test_data['t_name'] . '"/></td>';
                echo '<td colspan="2">Minimum pont:</td> <td colspan="2"><input type="text" name="min_pont" value="' . $test_data['min_point'] . '"/></td></tr>';

                $quest_mod = "SELECT `q_id`,`q_text`,`points` FROM `questions` WHERE `tq_id`=" . $test_id . ";";
                $result_quest = mysqli_query($conn, $quest_mod);
                while ($row = mysqli_fetch_assoc($result_quest)) {
                    echo '<tr><td>Kérdés szövege:</td> <td><input type="text" name="kerdes[' . $row['q_id'] . ']" value="' . $row['q_text'] . '"/></td>';
                    echo '<td>Pont:</td> <td><input type="text" name="pont[' . $row['q_id'] . ']" value="' . $row['points'] . '"/></td>';
                    $good_mod = "SELECT `a_id`, `a_text` FROM `answers` WHERE `question_id`=" . $row['q_id'] . " AND `is_good`=true;";
                    $result_good = mysqli_query($conn, $good_mod);
                    $good_answer = mysqli_fetch_assoc($result_good);

                    echo '<td><input type="text" name="jov[' . $row['q_id'] . ']" value="' . $good_answer['a_text'] . '"/></td></tr>';
                    
                    $wrong_mod = "SELECT `a_id`, `a_text` FROM `answers` WHERE `question_id`=" . $row['q_id'] . " AND `is_good`=false;";
                    $result_wrong = mysqli_query($conn, $wrong_mod);
                    echo '<tr>';
                    while ($wrong_row = mysqli_fetch_assoc($result_wrong)) {
                        echo '<td>Rossz válasz:</td> <td><input type="text" name="rosszvalasz[' . $row['q_id'] . '][' . $wrong_row['a_id'] . ']" value="' . $wrong_row['a_text'] . '"/></td>';
                    }
                    echo '</tr>';
                    echo'<tr class="gombok"><td ><button name="q_torol" onclick="deleteQuestion('. $row["q_id"] .')">Kérdés törlése</button></tr>';
                }
                echo '<tr class="gombok" ><td colspan="4"><button type="button" onclick="addQuestion(' . $test_id .')">Kérdés hozzáadása</button></td>';
                echo '<td colspan="4"> <td><input type="submit" value="Mentés"/></td></tr>'; // Updatelem az összes adatot
                echo '</table>';
                echo '</form>';
            }
        } else {
            echo "Nincs ilyen teszt.";
        }
    } else {
        echo "Nincs kiválasztott teszt.";
    }

    mysqli_close($conn);
}
echo '</body>
</html>';
?>
