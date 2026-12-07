<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('UMS_Controller.php');
class Authen_service extends UMS_Controller{

	public function __construct()
		{
			parent::__construct();
			$this->load->model('UMS/m_umuser');
		}

	function checklogin()
		{
			if(isset($_POST['username']) && isset($_POST['password'])){// echo "aaaa";die;	
				$data = array('status'=>false,'UsID'=>'','UsName'=>'');
				// some logic with MD5 to query
				$user = $this->m_umuser->check_login($_POST['username'],md5("O]O".$_POST['password']."O[O"));
				// check it can log in ?
				
				if($user){
					$data['status'] = true;
					$data['UsID'] = $user->row()->UsID;
					$data['UsName'] = $user->row()->UsName;
				}
				echo json_encode($data);
			}else{
				echo "Service Denied , Parameter Invalid!!! ";
			}	
		}
}	
?>