<?php
include_once("Oppms_controller.php");
class Design extends OPPMs_Controller{
	
	function __construct(){
		parent:: __construct();
		$this->load->model('OPPMS/M_camp_user');
	}
	
	function index(){
		//$data['m']=$this->M_camp_user->get_All();
		$br_name = array("Apple","HTC","Samsung");
		 $id = array();	
		 $name = array();
		 $item = array();
		 $price = array();
		 $sell = array();
		 $selltype = array();
		
		
		$obj = new stdClass();
		
		$arrlength = count($br_name);
		for($x = 0; $x < $arrlength; $x++) {
			$this->M_camp_user->br_name = $br_name[$x];
			$all=$this->M_camp_user->get_apple();
			foreach ($all->result() as $temp){
				array_push($name,$temp->br_name);
				array_push($item,$temp->item);
				array_push ($price,$temp->price);
				array_push($id,$temp->br_id);	
			}
			$seller = $this->M_camp_user->get_seller();
			foreach ($seller->result() as $temp){
				array_push($selltype,$temp->br_name);
				array_push($sell,$temp->sell);
				
			}
			
			
		}
		$obj->br_id = $id;
		$obj->br_name = $name;
		$obj->item = $item;
		$obj->price = $price;
		$obj->seller = $sell;
		$obj->selltype =$selltype;
		$data['m'] = $obj;
		//var_dump($json_data);
		//echo json_encode($json_data);
		
		$this->output('OPPMS/gobtest/v_home',$data);
		
	}
	
	
	
	
	
}
?>