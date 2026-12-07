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


	$mysqli->query("SET NAMES 'utf8' ");
	//config
	$sql = "SELECT * FROM `saminar`;";
	$result=$mysqli->query($sql);
	$obj = $result->fetch_object();
	// echo $obj->username;
	$data['iduser'] = array();
	while($row = mysqli_fetch_assoc($result)){
		array_push($data['iduser'], $row);
	}
	
	echo json_encode($data,JSON_NUMERIC_CHECK);
	//echo json_encode( $data, JSON_NUMERIC_CHECK );
?>