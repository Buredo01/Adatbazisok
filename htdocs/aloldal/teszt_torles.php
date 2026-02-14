<?php
    require("../php/repeat.php");
    page_start();
    echo'
    <!DOCTYPE html>
    <html>
    <head>
        <title>Teszt törlése</title>';
        css();
    echo'</head>
    <body>';
    if(isset($_SESSION['user-id']) && (role($_SESSION["user-id"], "Admin") || role($_SESSION["user-id"], "Tanár"))){
     
        echo'<h2>Teszt törlése</h2>';
        $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
        mysqli_query($conn, "SET NAMES UTF8");
        mysqli_set_charset($conn, 'utf8');

            if (isset($_POST['delete_test']) && isset($_POST['test_id'])) {
                $test_id = $_POST['test_id'];

                // Ellenőrizd, hogy a kiválasztott teszt létezik az adatbázisban
                $check_query = "SELECT t_id FROM tests WHERE t_id = $test_id";
                $result = mysqli_query($conn, $check_query);
                if (mysqli_num_rows($result) > 0) {

                    $check_f = "SELECT filled_id FROM filled WHERE which = $test_id";
                    $result_f = mysqli_query($conn, $check_f);

                    if (mysqli_num_rows($result_f) > 0) {
                        while ($row_f = mysqli_fetch_assoc($result_f)) {
                            $filled_id = $row_f['filled_id'];
                            delete_filled($conn, $filled_id);
                        }
                    }
                    delete_test($conn, $test_id);
                    echo "A teszt sikeresen törölve lett.";
                }
                else{
                    echo "Nincs ilyen teszt.";
                }
            }
            else{
                echo "Nincs kiválasztott teszt.";
            }

        echo '<form method="POST">
            <label for="test_select">Válassz egy tesztet a törléshez:</label>
            <select name="test_id" id="test_select">';

            if(role($_SESSION["user-id"], "Admin")){
                $test_query = "SELECT t_id, t_name FROM tests";
                $test_result = mysqli_query($conn, $test_query);
            }
            else{
                $test_query = "SELECT t_id, t_name FROM tests WHERE creator=".$_SESSION['user-id'].";";
                $test_result = mysqli_query($conn, $test_query);
            }
                while ($row = mysqli_fetch_assoc($test_result)) {
                    echo "<option value='" . $row['t_id'] . "'>" . $row['t_name'] . "</option>";
                }
            echo'</select>
                <input type="submit" name="delete_test" value="Törlés">
        </form>';
        
        mysqli_close($conn);
}

echo '</body>
</html>';
?>


