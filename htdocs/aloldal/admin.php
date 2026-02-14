<?php
    require("../php/repeat.php");
    page_start();
    
    echo '
    <!DOCTYPE html>
    <html>
    <head>
            <title>Admin</title>';
        css();
    echo'</head>
    <body>';
    if(isset($_SESSION['user-id']) && role($_SESSION['user-id'], "Admin")){

        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
        mysqli_set_charset($conn, 'utf8');
        
        //TESZTEK
        echo '<div>
            <button type="button" onclick ="addTest()">Teszt létrehozás</button>
            <button type="button" onclick ="deleteTest()">Teszt törlés</button>
            <button type="button" onclick ="modifyTest()">Teszt Módosítás</button>
        </div>';

        $sql = "SELECT `t_id`,`t_name`,`c_date`,`min_point`, `name` FROM `tests`, `users` WHERE tests.creator=users.f_id;";
        $res = mysqli_query($conn, $sql) or die('Hibás utasítás!');
    
        echo '<h2>Létrehozott tesztek:</h2>';
        echo '<table border="1">';
        echo '<tr>';
        echo '<th>ID</th>';
        echo '<th>Teszt név</th>';
        echo '<th>Készítő</th>';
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
                echo '<td>' . $current_row["t_id"] . '</td>';
                echo '<td>' . $current_row["t_name"] . '</td>';
                echo '<td>' . $current_row["name"] . '</td>';
                echo '<td>' . $current_row["c_date"] . '</td>';
                echo '<td>' . $current_row["min_point"] . '</td>';
                echo '<td>' . $count_row["sum"] . '</td>';
                echo '</tr>';
            }
        }
        echo '</table>';

        echo '<h2>Teszt kitöltések:</h2>';

        // Legördülő lista létrehozása a tesztek kiválasztásához
        echo '<form method="POST" action="">';
        echo '<label for="testSelect">Válassza ki a tesztet:</label>';
        echo '<select name="selectedTest" id="testSelect">';
        
        $sql_tests = "SELECT `t_id`,`t_name` FROM `tests`;";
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
            echo '<th>ID</th>';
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
                echo '<td>' . $current_row["filled_id"] . '</td>';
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

        //Felhasználók
        echo '<div>
        <button type="button" onclick ="deleteUser()">Felhasználó törlés</button>
        <button type="button" onclick ="AllUser()">Összes Felhasználó</button>
        <button type="button" onclick ="changeRole()">Szerepkör beállítás</button>
        </div>';

        $users = "SELECT f_id, `name`, user_name, email, r_name FROM users, roles WHERE r_id=`role` AND is_login=true;";
        $res_users = mysqli_query($conn, $users) or die('Hibás utasítás!');
    
        echo '<h2>Bejelentkezett felhasználók:</h2>';
        echo '<table border="1">';
        echo '<tr>';
        echo '<th>ID</th>';
        echo '<th>Név</th>';
        echo '<th>Felhasználó név</th>';
        echo '<th>email</th>';
        echo '<th>Szerepkör</th>';
        echo '</tr>';
    
        if(mysqli_num_rows($res_users) > 0){
            while ($current_row = mysqli_fetch_assoc($res_users)) {
                echo '<tr>';
                echo '<td>' . $current_row["f_id"] . '</td>';
                echo '<td>' . $current_row["name"] . '</td>';
                echo '<td>' . $current_row["user_name"] . '</td>';
                echo '<td>' . $current_row["email"] . '</td>';
                echo '<td>' . $current_row["r_name"] . '</td>';
                echo '</tr>';
            }
        }
        echo '</table>';
    }
    echo '</body>
    </html>';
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

    function deleteUser() {
        window.location.href = "delete_user.php";    
    }

    function AllUser() {
        window.location.href = "all_user.php";    
    }

    function changeRole() {
        window.location.href = "modify_role.php";
    }

</script>