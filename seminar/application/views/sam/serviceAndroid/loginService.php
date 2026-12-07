<?php
	header("Content-type: application/json");
	$DB_USER="tsp_sam";
	$DB_PASS="tsp_sam@!2016";
	$DB_HOST="localhost";
	$DB_NAME="test";
	$mysqli = new mysqli($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);
	if(mysqli_connect_errno()){
		printf("Connect failed: %s\n ",mysqli_connect_error());
		exit();
	}

		if(isset($_POST["username"])){
		
			//$sql = "SELECT * FROM `user_login` where username='".$_POST["username"]."' AND password = '".$_POST["password"]."';";
			//$sql = "SELECT * FROM `user_login` where username='user1';";
		
			// $result=$mysqli->query($sql);
			// $data['iduser'] = array();
			// while($row = mysqli_fetch_assoc($result)){
			// 	array_push($data['iduser'], $row);
			// }
			$data['checkk'] = true;
			echo json_encode($data);

		}

?>