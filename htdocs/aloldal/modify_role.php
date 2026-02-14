<?php
require("../php/repeat.php");
page_start();
echo '
<!DOCTYPE html>
<html>
<head>
    <title>Szerepkör Módosítás</title>';
    css();
echo'</head>
<body>
    <h2>Szerepkör Módosítás</h2>';
if (isset($_SESSION['user-id']) && role($_SESSION["user-id"], "Admin")) {


    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
    mysqli_query($conn, "SET NAMES UTF8");
    mysqli_set_charset($conn, 'utf8');

    echo '<form method="POST" action="../php/change_role.php">
            <label for="user_select">Válassz egy felhasználót:</label>
            <select name="user_id" id="user_select">';
            $user_query = "SELECT f_id, `name`, user_name FROM users";
            $user_result = mysqli_query($conn, $user_query);
      
            while ($row = mysqli_fetch_assoc($user_result)) {
                echo "<option value='" . $row['f_id'] . "'>" . $row['name'] ." : ". $row['user_name'] ."</option>";
            }
            echo '</select>

            <label for="role_select">Válassz egy szerepkört:</label>
            <select name="role_id" id="role_select">';
            $roles_query = "SELECT r_id, r_name FROM roles";
            $roles_result = mysqli_query($conn, $roles_query);
      
            while ($row = mysqli_fetch_assoc($roles_result)) {
                echo "<option value='" . $row['r_id'] . "'>" . $row['r_name'] . "</option>";
            }
            echo '</select>

                 <input type="submit" name="mod_test" value="Módosítás">
        </form>';

    mysqli_close($conn);
}
echo '</body>
</html>';
?>
