<?php
    require("../php/repeat.php");
    page_start();
    echo '
    <!DOCTYPE html>
    <html>
    <head>
              <title>Osszes felhasznalo</title>';
        css();
    echo'</head>
    <body>';
    if(isset($_SESSION['user-id']) && role($_SESSION['user-id'], "Admin")){

        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
        mysqli_set_charset($conn, 'utf8');
        
        //Felhasználók
        echo '<div>
        <button type="button" onclick ="deleteUser()">Felhasználó törlés</button>
        <button type="button" onclick ="changeRole()">Szerepkör beállítás</button>
        </div>';

        $users = "SELECT f_id, `name`, user_name, email, r_name FROM users, roles WHERE r_id=`role`;";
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
    function deleteUser() {
        window.location.href = "delete_user.php";    
    }

    function changeRole() {
        window.location.href = "modify_role.php";
    }
</script>