<?php
    require("../php/repeat.php");
    page_start();
    echo'
    <!DOCTYPE html>
    <html>
    <head>
        <title>Felhasználó törlés</title>';
        css();
    echo'</head>
    <body>';
    if(isset($_SESSION['user-id']) && role($_SESSION["user-id"], "Admin")){
        echo'<h2>Felhasználó törlés</h2>';
        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
        mysqli_query($conn, "SET NAMES UTF8");
        mysqli_set_charset($conn, 'utf8');

        echo '<form method="POST" action="../php/del_user.php">
            <label for="user_select">Válassz egy felhasználót a törléshez:</label>
            <select name="user_id" id="user_select">';

            $test_query = "SELECT f_id, `name` FROM users WHERE f_id!=".$_SESSION['user-id'].";";
            $test_result = mysqli_query($conn, $test_query);
            while ($row = mysqli_fetch_assoc($test_result)) {
                echo "<option value='" . $row['f_id'] . "'>" . $row['name'] . "</option>";
            }

            echo'</select>
                <input type="submit" name="delete_user" value="Törlés">
        </form>';
        
        mysqli_close($conn);
    }
    echo '</body>
    </html>';
?>


