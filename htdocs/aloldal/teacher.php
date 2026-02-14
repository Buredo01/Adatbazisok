<?php
    require("../php/repeat.php");
    page_start();
    echo '
    <!DOCTYPE html>
    <html>
    <head>
            <title>Tanári oldal</title>';
        css();
        ?>
        <script type="text/javascript">
            function addTest() {
                window.location.href = "add_test.php";    
            }

            function deleteTest() {
                window.location.href = "teszt_torles.php";    
            }

            function modifyTest() {
                window.location.href = "modify_test.php";    
            }

            function megnez(id) {
                window.location.href = "answers.php?id=" + id;
            }
        </script>
        <?php
    echo'</head>
    <body>';


    if(isset($_SESSION['user-id']) && (role($_SESSION['user-id'],'Tanár') || role($_SESSION['user-id'],'Admin'))){
        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
        mysqli_set_charset($conn, 'utf8');

        echo '<div>
            <button type="button" onclick ="addTest()">Teszt létrehozás</button>
            <button type="button" onclick ="deleteTest()">Teszt törlés</button>
            <button type="button" onclick ="modifyTest()">Teszt Módosítás</button>
        </div>';

        $sql = "SELECT `t_id`,`t_name`,`c_date`,`min_point` FROM `tests` WHERE `creator`=".$_SESSION['user-id'].";";
        $res = mysqli_query($conn, $sql) or die('Hibás utasítás!');
    
        echo '<h2>'.$_SESSION['user-name'].' által létrehozott tesztek:</h2>';
        echo '<table border="1">';
        echo '<tr>';
        echo '<th>Teszt név</th>';
        echo '<th>Létrehozás dátuma</th>';
        echo '<th>Minimum pont</th>';
        echo '<th>Eddigi kitöltések</th>';
        echo '</tr>';
    
        if(mysqli_num_rows($res) > 0){
            while ($current_row = mysqli_fetch_assoc($res)) {
                $szam = "SELECT COUNT(`filled_id`) as sum FROM `filled` WHERE `which`=".$current_row["t_id"].";";
                $res_szam = mysqli_query($conn, $szam) or die('Hibás utasítás!');
                $count_row = mysqli_fetch_assoc($res_szam);

                echo '<tr>';
                echo '<td>' . $current_row["t_name"] . '</td>';
                echo '<td>' . $current_row["c_date"] . '</td>';
                echo '<td>' . $current_row["min_point"] . '</td>';
                echo '<td>' . $count_row["sum"] . '</td>';
                echo '</tr>';
            }
        }
        echo '</table>';

        echo '<h2>'.$_SESSION['user-name'].' tesztjeinek kitöltései:</h2>';

        // Legördülő lista létrehozása a tesztek kiválasztásához
        echo '<form method="POST" action="">';
        echo '<label for="testSelect">Válassza ki a tesztet:</label>';
        echo '<select name="selectedTest" id="testSelect">';
        
        $sql_tests = "SELECT `t_id`,`t_name` FROM `tests` WHERE `creator`=".$_SESSION['user-id'].";";
        $res_tests = mysqli_query($conn, $sql_tests) or die('Hibás utasítás!');
        
        while ($test_row = mysqli_fetch_assoc($res_tests)) {
            echo '<option value="' . $test_row["t_id"] . '">' . $test_row["t_name"] . '</option>';
        }
        
        echo '</select>';
        echo '<input type="submit" name="submitTest" value="Teszt kiválasztása">';
        echo '</form>';

        // Teszt kiválasztása és kilistázása
        if (isset($_POST['submitTest'])) {
            $selectedTestId = $_POST['selectedTest'];

            $sql_fil = "SELECT filled.`filled_id`, tests.t_name, filled.`f_date`,tests.min_point, filled.`f_number`, filled.`score`, users.name FROM `filled`, tests, users WHERE `who`=f_id AND which=".$selectedTestId." AND which=tests.t_id;";
            $res_fil = mysqli_query($conn, $sql_fil) or die('Hibás utasítás!');
    
            echo '<table border="1">';
            echo '<tr>';
            echo '<th>Teszt név</th>';
            echo '<th>Kitöltés dátuma</th>';
            echo '<th>Minimum pont</th>';
            echo '<th>Ki</th>';
            echo '<th>Hanyadik kitöltés</th>';
            echo '<th>Elért pont</th>';
            echo '<th>Sikeresség</th>';
            echo '<th>Válaszok megnézése</th>';
            echo '</tr>';
        
            while ($current_row = mysqli_fetch_assoc($res_fil)) {
                echo '<tr>';
                echo '<td>' . $current_row["t_name"] . '</td>';
                echo '<td>' . $current_row["f_date"] . '</td>';
                echo '<td>' . $current_row["min_point"] . '</td>';
                echo '<td>' . $current_row["name"] . '</td>';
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
            echo '</table>';
        }else{
            echo "Válassz ki egy tesztet a kitöltések megtekintéséhez!";
        }
    }
    echo '</body>
    </html>';
?>