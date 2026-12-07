<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class ServiceAndroid extends Sms_controller
{
	function __construct(){
        parent::__construct();

    }

	public function index(){
		$this->getData();
	}
	public function getData(){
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
	$sql = "SELECT * FROM test;";
	$result=$mysqli->query($sql);
	$data['SunData'] = array();
	while($row = mysqli_fetch_assoc($result)){
		array_push($data['SunData'], $row);
	}
	
	echo json_encode( $data, JSON_NUMERIC_CHECK );
	}


}//end class Ses_controller

?>