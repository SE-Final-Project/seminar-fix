<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_index extends Main_con {

	function __construct(){
		parent::__construct();
	}
	
	//index
	public function Index()
	{	
		$this->output('AMP/HR/v_menu');
	} 
	
}//END

?>