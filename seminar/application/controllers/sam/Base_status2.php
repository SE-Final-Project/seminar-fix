 <?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
 
 class Base_status2 extends Sms_controller{
    public function __construct(){
      parent::__construct();
    }//__construct

    public function index(){
     
      //print_r($data["rs_t"]);
      $this->output($this->config->item("sms_folder")."info_base/v_info_base_status2"); 
    }//index
}	
?>