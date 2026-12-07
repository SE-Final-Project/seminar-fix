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
			$sql = "SELECT * FROM `user_login` where username='".$_POST["username"]."' AND password = '".$_POST["password"]."';";
			//$sql = "SELECT * FROM `user_login` where username='".$_POST["username"]."';";
		
			$result=$mysqli->query($sql);
			//$num_rows = mysql_num_rows($result);

			// $data['iduser'] = array();
			// while($row = mysqli_fetch_assoc($result)){
			// 	array_push($data['iduser'], $row);
			//  }
			$nr=$result->num_rows;
			 if($nr>0){
				$data['check'] = true;
				echo json_encode($data);
			 }else{
					$data['check'] = false;
					echo json_encode($data);
			}
			
		// if($_POST["username"] == 'user1' && $_POST["password"] == 'password1'){
		// 	$data['check'] = true;
		// 	echo json_encode($data);
		// }else{
		// 	echo json_encode(array('check' => false));
		// }	
	}

	$mysqli->query("SET NAMES 'utf8' ");
	//config
	$sql = "SELECT * FROM `user_login`;";
	$result=$mysqli->query($sql);
	//$obj = $result->fetch_object();
	// echo $obj->username;
	$data['iduser'] = array();
	while($row = mysqli_fetch_assoc($result)){
		array_push($data['iduser'], $row);
	}
	
	echo json_encode($data);
?>