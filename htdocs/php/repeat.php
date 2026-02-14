<?php
function page_start() {

	if(!isset($_SESSION)){
		session_start();
		$_SESSION['index']=false;
	}
	echo '<div class="menu">
		<a class="menu-link" href="../aloldal/bejelentkezes.php"> Bejelentkezés </a>
		<a class="menu-link" href="../index.php"> Összes teszt </a>
		<a class="menu-link" href="../aloldal/sajat.php"> Kitöltött tesztjeim </a>';
	if(isset($_SESSION) && isset($_SESSION['user-id'])){
	
		if(role($_SESSION['user-id'], "Tanár") || role($_SESSION['user-id'], "Admin")){
			echo '<a class="menu-link" href="../aloldal/teacher.php"> Tanár </a>';
		}
		if(role($_SESSION['user-id'], "Admin")){
			echo '<a class="menu-link" href="../aloldal/admin.php"> Admin</a>';
		}
						

		echo '<form method="POST">
			<input type="submit" name="kij" value="Kijelentkezés: '.$_SESSION['user-name'].'"/>
			</form>';

		if(isset($_POST['kij'])){
			log_out();
		}
	}
	echo'</div>';
}

function css(){
	echo '<link rel="stylesheet" href="../css/alap.css">';
}

function role($id, $name){
	if(isset($id) && isset($name)){
		$conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
		$sql_role = "SELECT `f_id` FROM `users` WHERE `f_id`=".$id." AND `role`=(SELECT r_id FROM roles WHERE `r_name`='".$name."');";
		$result_role = mysqli_query($conn, $sql_role);

		if($result_role){
			if(mysqli_num_rows($result_role) > 0){
				return true;
			}else{
				return false;
			}
		}else{
			echo "Hiba!";
		}
		
	}
}

function udvozol(){
	if(isset($_SESSION['user-id'])){
		echo "Üdvözlünk: ".$_SESSION['user-name'];
	}
}

function log_out() {
    $conn = mysqli_connect('localhost', 'root', '', 'moodle_tests') or die("Hibás csatlakozás!");
    $sql_log = "UPDATE `users` SET `is_login`=false WHERE `f_id`=".$_SESSION['user-id'].";";
    $result = mysqli_query($conn, $sql_log);
	$is_index=$_SESSION['index'];
    session_unset();
    session_destroy();
	echo "Sikeres kijelentkezés!";
		if($is_index==true){
			echo '<button name="oke" onclick="loadMainLogin()">OK</button>';
		}else{
			echo '<button name="ok" onclick="loadAlLogin()">OK</button>';
		}
}
?>

<script type="text/javascript">
	 function loadMainLogin() {
        window.location.href = "aloldal/bejelentkezes.php";    
    }

    function loadAlLogin() {
        window.location.href = "bejelentkezes.php";    
    }
</script>

<?php

function delete_test($conn, $test_id) {
	$test_id = mysqli_real_escape_string($conn, $test_id);

	if($test_id > 0){
			// Először töröljük a válaszokat
			$del_answers = "DELETE FROM answers WHERE question_id IN (SELECT q_id FROM questions WHERE tq_id='$test_id');";
			$result_del_answers = mysqli_query($conn, $del_answers);

			// Töröljük a kérdéseket
			$del_questions = "DELETE FROM questions WHERE tq_id='$test_id';";
			$result_del_questions = mysqli_query($conn, $del_questions);

			// Töröljük a tesztet
			$del_test = "DELETE FROM tests WHERE t_id='$test_id';";
			$result_del_test = mysqli_query($conn, $del_test);
	}
}

function delete_question($conn, $question_id) {
	$question_id = mysqli_real_escape_string($conn, $question_id);

	if($question_id > 0){
			// Először töröljük a válaszokat
			$del_answers = "DELETE FROM answers WHERE question_id =".$question_id.";";
			$result_del_answers = mysqli_query($conn, $del_answers);

			// Töröljük a kérdéseket
			$del_questions = "DELETE FROM questions WHERE q_id=".$question_id.";";
			$result_del_questions = mysqli_query($conn, $del_questions);
	}
}

function delete_filled($conn, $filled_id){
	$f_id = mysqli_real_escape_string($conn, $filled_id);

	if ($f_id > 0) {
		// Először töröljük a válaszokat
		$del_aq = "DELETE FROM `answered_questions` WHERE `aq_id`='$f_id';";
		$result_del_aq = mysqli_query($conn, $del_aq);

		// Töröljük a kitöltést
		$del_f = "DELETE FROM filled WHERE filled_id='$f_id';";
		$result_del_f = mysqli_query($conn, $del_f);
	}
}

?>