 <?php 
 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_define_SR1 extends Amis_con {
	
	function __construct(){
		parent::__construct();
	}
	public function index(){
		$this->output($this->config->item('amp_path_regist').'v_test_skill_home');//ส่งdataไปหน้าวิว
	}
	
}
?>