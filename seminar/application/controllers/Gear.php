<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('UMS_Controller.php');
class Gear extends UMS_Controller{
/* version 1.7 update 11/03/2557 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('UMS/m_umuser');
		$this->load->model('UMS/m_umusergroup');
		$this->load->model('UMS/m_umsystem');
		$this->load->model('UMS/m_umlog');
	}
	public function index()
	{
		// remove old session off this system
		//$this->session->unset_userdata('GpID');
		//$this->session->unset_userdata('StID');
		$this->session->unset_userdata('HOME');
		$this->session->unset_userdata('URL');
		$this->session->unset_userdata('MnID');
		$this->session->unset_userdata('MnURL');
		$this->session->unset_userdata('MnNameT');
		$this->session->unset_userdata('SysName');
		if($this->checkUser())
		{// Have Session data
			$data['permission'] = $this->m_umusergroup->get_gear()->result_array();
			$data['system'] = $this->m_umusergroup->get_system()->result_array();
			// $data['permission_old'] = $this->m_umusergroup->get_gear_old()->result_array(); //ums เก่า
			// $data['system_old'] = $this->m_umusergroup->get_system_old()->result_array(); //ums เก่า
			/*$date = array();
			foreach($data['system'] as $system){
				$data['temp'] = $system['GpIcon'];
				$this->m_umicon->IcName = $data['temp'];
				$temp = $this->m_umicon->get_date_by_name()->result_array();
			}
			}*/
			$data['save'] = explode("?",get_cookie('gear'.$this->session->userdata('UsID')));
			//$data['save'] = explode("?",$this->session->userdata('save')); old version get savedata from session
			/*foreach($data['save'] as $loop)
			{
				echo $loop;
			} for debugging*/
			$this->output('Gear/Gear',$data);
		}
		else
		{
			$this->login();
			//redirect('https://'.base_url().'/index.php/gear/login','refresh');
		}
	}

	public function login()
	{
		// force_ssl();
		// $this->load->view('Gear/login');
		$this->load->view('Gear/extras-login');
	}

	function checklogin()
	{
		// pre(md5("O]O".$_POST['password']."O[O"));die;
		// some logic with MD5 to query
		$user = $this->m_umuser->check_login($_POST['username'],md5("O]O".$_POST['password']."O[O"));
		// check it can log in ?
		if(!$user)
		{
			if($this->config->item('ldap_on')=="on"){
				$this->load->library('service_ldap');
				$this->service_ldap->connect();
        echo "<span class='hide xdx' >";
        var_dump($this->service_ldap->authenticate($_POST['username'],$_POST['password']));
        echo "</span>";

				if($this->service_ldap->authenticate($_POST['username'],$_POST['password']))
				{
					$user = $this->m_umuser->check_user($_POST['username']);
					if(!$user)
					{
						$this->m_umlog->loginfailed();
					}
					else
					{
						$usr = $user->row_array();
						$this->session->set_userdata('UsID',$usr['UsID']);
						$this->session->set_userdata('UsPsCode',$usr['UsPsCode']);
						$this->session->set_userdata('UsLogin',$usr['UsLogin']);
						$this->session->set_userdata('UsDpID',$usr['UsDpID']);
						$this->session->set_userdata('UsName',$usr['UsName']);
						$this->session->set_userdata('dpName',$usr['dpName']);
						$this->session->set_userdata('UsWgID',$usr['UsWgID']);
						$this->session->set_userdata('UsAdmin',$usr['UsAdmin']);
						$this->session->set_userdata('logged_in',TRUE);
						$this->m_umlog->login();
					}
				}
				else
				{
				// when log in fail it have 2 case
				// If it has user but password wrong
					$user = $this->m_umuser->check_user($_POST['username']);
					if($user)
					{
						foreach ($user->result_array() as $usr)
						{
							$this->m_umlog->wrongpass($usr['UsID']);
							break;
						}

					}
					// or It don't have Account
					else
					{	//
						$this->m_umlog->loginfailed();
					}
				}
				$this->service_ldap->close();
			}else{
				// when log in fail it have 2 case
				// If it has user but password wrong
				$user = $this->m_umuser->check_user($_POST['username']);

				if($user)
				{
					foreach ($user->result_array() as $usr)
					{
						$this->m_umlog->wrongpass($usr['UsID']);
						break;
					}
				}
				// or It don't have Account
				else
				{	//
					$this->m_umlog->loginfailed();
				}
			}
		}
		else
		{
			// echo "dddd";die;
		// create a session to log in this main system
			foreach ($user->result_array() as $usr)
			{
				$this->session->set_userdata('UsID',$usr['UsID']);
				$this->session->set_userdata('UsPsCode',$usr['UsPsCode']);
				$this->session->set_userdata('UsLogin',$usr['UsLogin']);
				$this->session->set_userdata('UsDpID',$usr['UsDpID']);
				$this->session->set_userdata('UsName',$usr['UsName']);
				$this->session->set_userdata('dpName',$usr['dpName']);
				$this->session->set_userdata('UsWgID',$usr['UsWgID']);
				$this->session->set_userdata('UsAdmin',$usr['UsAdmin']);
				$this->session->set_userdata('logged_in',TRUE);
				$this->m_umlog->login();
				break;
			}
		}

			if($_POST['username'] == $_POST['password'])
			{
			redirect('user/CheckPassChange', 'refresh');
			}

		redirect('gear', 'refresh');
	}

	function setGear($StID,$GpID,$URL)
	{	// remove old session off this system
		//$this->session->unset_userdata('GpID');
		//$this->session->unset_userdata('StID');
		//this->create session to set menu is this user have accessable						try this if want to check session echo $StID and echo $GpID;
		$this->session->set_userdata('GpID',$GpID);
		$this->session->set_userdata('StID',$StID);

		// logging
		$GpName=$this->m_umgroup->get_name($GpID);
		$this->session->set_userdata('GpName',$GpName);
		$Sys=$this->m_umsystem->get_sys($StID);
		$URL = str_replace(".","/",$URL);
		//echo $URL;die;
		$this->session->set_userdata('HOME',$URL);
		$this->session->set_userdata('SysName',$Sys['StAbbrE']);
		$this->m_umlog->getgear($GpName,$Sys['StNameT']);

		//This use input type hidden to post Link of that System to go to it
		redirect($URL,'refresh');

	}
	function saveGear()
	{
		/*if($this->session->userdata('save')) for old version get save data from session
		{
			$this->session->unset_userdata('save');
		}
		$this->session->set_userdata('save',$this->input->post('contents',TRUE));*/
		delete_cookie('gear'.$this->session->userdata('UsID'));
		set_cookie('gear'.$this->session->userdata('UsID'),$this->input->post('contents',TRUE),60*60*24*90);
	}
	function logout()
	{
		$this->m_umlog->logout();
		$this->session->unset_userdata('HOME');
		$this->session->unset_userdata('URL');
		$this->session->unset_userdata('MnID');
		$this->session->unset_userdata('MnURL');
		$this->session->unset_userdata('MnNameT');
		$this->session->unset_userdata('UsID');
		$this->session->unset_userdata('GpID');
		$this->session->unset_userdata('StID');
		$this->session->unset_userdata('UsPsCode');
		$this->session->unset_userdata('UsLogin');
		$this->session->unset_userdata('SysName');
		$this->session->unset_userdata('UsName');
		$this->session->unset_userdata('dpName');
		$this->session->unset_userdata('logged_in');
		$this->session->unset_userdata('GpName');
		$this->session->unset_userdata('UsWgID');
		$this->session->unset_userdata('UsAdmin');
		redirect('gear','refresh');

	}
	function changelang($oldurl){

		if($this->session->userdata('Language')=="TH"){
			$this->session->set_userdata('Language',"EN");
		}else if($this->session->userdata('Language')=="EN"){
			$this->session->set_userdata('Language',"TH");
		}
		redirect(str_replace("..","/",$oldurl),'refresh');
	}
	function error()
	{
		$this->output('error');
	}
}
?>
