<?php  
/* Class Attend_late_time
 * Controller for manage Attend late time
 * @author: Teerawat
 * @Create Date: 2561-11-23
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Attend_con.php");
class Attend_late_time extends Attend_con {

	public $sys_path;
	function __construct(){
		parent::__construct();
		$this->sys_path = $this->sys_dir.$this->module;
	}
	
/* fn asch_late_time
 * Display manage late time
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-23
*/
	function asch_late_time(){
		$this->load->model($this->sys_path.'/M_attend_late_time','alt');
		$data['rs_late'] = $this->alt->get_all()->result();
		$this->output($this->sys_path.'/v_asch_late_time',$data);
	}//asch_late_time
	
/* fn alt_del
 * for delete late time
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-23
*/
	function alt_del(){
		$this->load->model($this->sys_path.'/M_attend_late_time','alt');
		$this->alt->alt_id =$this->input->post("alt_id");
		$this->alt->delete();
		$data = "";
		echo json_encode($data);
	}//asch_late_time
	
/* fn alt_insert
 * for delete late time
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-23
*/
	function alt_insert(){
		$this->load->model($this->sys_path.'/M_attend_late_time','alt');
		$this->alt->alt_date = splitDateForm3($this->input->post("alt_date"));
		$this->alt->alt_time = $this->input->post("alt_time");
		$this->alt->alt_comment = $this->input->post("alt_comment");
		$this->alt->insert();
		$data = "";
		echo json_encode($data);
	}//asch_late_time
	
/* fn get_late_by_key
 * get late time by key
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-26
*/
	function get_late_by_key(){
		$this->load->model($this->sys_path.'/M_attend_late_time','alt');
		$this->alt->alt_id =$this->input->post("alt_id");
		$data = $this->alt->get_by_key()->row_array();
		if(!empty($data['alt_date'])){
			$data['alt_date'] = splitDateDb3($data['alt_date'],"/");
		}
		echo json_encode($data);
	}//asch_late_time
	
	
/* fn update_late_time
 * update late time
 * @input: 
 * @output: 
 * @author: Teerawat
 * @Create Date: 2561-11-26
*/
	function update_late_time(){
		$this->load->model($this->sys_path.'/M_attend_late_time','alt');
		$this->alt->alt_id = $this->input->post("alt_id");
		if(!empty($this->input->post("alt_date"))){
			$this->alt->alt_date = splitDateForm3($this->input->post("alt_date"));
		}else{
			$this->alt->alt_date = null;
		}
		$this->alt->alt_time = $this->input->post("alt_time");
		$this->alt->alt_comment = $this->input->post("alt_comment");
		$this->alt->update();
		$data = "";
		echo json_encode($data);
	}//asch_late_time
	
}
?>