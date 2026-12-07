<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_sequen_weight extends Amis_con {

	public function __construct(){
		//call parent::__construct() for use $this->load
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."m_sequen_weight","m_seq");
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->load->model($this->config->item("amp_path")."m_model_type","mt");
	}

	public function index()
	{
		$data['af'] = $this->af->getAll();
		$this->output($this->config->item('amp_path').'v_showFormAssessForSequen',$data);
	}
	
	public function showSequenQT($smdt_id,$sa_id,$type,$af_id)
	{
		$this->m_seq->smdt_id = $smdt_id;
		$this->m_seq->smdt_sa_id = $sa_id;
		$data['smdt_id'] = $smdt_id;
		$data['af_id'] = $af_id;
		$data['type'] = $type;
		
		$data['question'] = $tmp = $this->m_seq->getallByAFandSA($type)->result_array();
		if($tmp!=NULL){	
			$data['title'] = $tmp[0]["sa_topic"];
		}	

		$this->output($this->config->item('amp_path').'v_sequen_weight',$data);
	}
	
	public function showSequenSA($af_id=0)
	{
		$this->m_seq->af_id = $af_id;
		$data['af_id'] = $af_id;
		$tmp1 = $this->m_seq->getallSecAll(); 
		
		
		
		
		$i=0;
		$j=0;
		$k=0;
		$data['layer1'][0] = array();
		$data['layer2'][0][0] = array();
		$data['layer3'][0][0][0] = array();
		$data['title'] = array();
		
		//if($tmp1->num_rows()!=0){
		foreach($tmp1->result() as $row1){
			$j=0;
			//echo $row1->sa_topic."<br>";
			$data['layer1'][$i] = $this->m_seq->getFirstLayer($row1->sa_id);
			$data['title'] = $row1->af_name;
			//echo $i;
			//echo "<pre>";
			//print_r ($data['layer1'][1]->result());
			//print_r($this->m_seq->getFirstLayer($row1->sa_id)->result());
			//echo "</pre>";
			
			$this->m_seq->sa_id = $row1->sa_id;
			$this->m_seq->sa_seq = $row1->sa_seq;
			$tmp2 = $this->m_seq->getallSubSecAll();
			foreach($tmp2->result() as $row2){
				//echo $row2->mdt_name;
				$data['layer2'][$i][$j] = $this->m_seq->getallSubSecAll($row2->mdt_id);
				
				$this->m_seq->smdt_sa_id = $row2->sa_id;
				$this->m_seq->smdt_id = $row2->smdt_id;
				$this->m_seq->smdt_mdt_id = $row2->smdt_mdt_id;
				$type = $this->m_seq->smdt_mdt_id;
				//echo $this->m_seq->smdt_mdt_id."<br>";
				$tmp3 = $this->m_seq->getallByAFandSA($type);
				
				//foreach($tmp3->result() as $row3){
					//echo $row3->qt_detail."<br>"."<br>";
					
					$data['layer3'][$i][$j][0] = $this->m_seq->getallByAFandSA($type);
					//echo "layer i: ".$i." j: ".$j." k: ".$k."<br><pre>";
				//print_r($data['layer3'][$i][$j][0]->result());
				//echo "</pre>";
					
					//$k+=1;
				//}
				//echo "<pre>";
				//print_r($tmp3->result());
				//echo "</pre>";
				//die;
				
				
				$j+=1;
			}
			$i+=1;
		}
//print_r($data['layer1']);
//die;
		$data['question'] = $tmp = $this->m_seq->getallByAFandSA($type)->result_array();
		$data['SubAll'] = $tmp = $this->m_seq->getallSubSecAll()->result_array();
		$data['secAll'] = $tmp = $this->m_seq->getallSecAll()->result_array(); 
		$this->output($this->config->item('amp_path').'v_sequen_weightSA',$data);
	}
	
	public function showSequenSubSA($sa_id,$af_id)
	{
		$this->m_seq->sa_id = $sa_id;
		$data['af_id'] = $af_id;
		$data['sa_id'] = $sa_id;
		$data['SubAll'] = $tmp = $this->m_seq->getallSubSecAll()->result_array();
		if($tmp!=NULL){
			$data['title'] = $tmp[0]["af_topic"];
		}
		//print_r(); die;
		$this->output($this->config->item('amp_path').'v_sequen_weightSubSA',$data);
	}
	

	
	public function saveSeqQT(){
		
		//sqtmdt_id: $(this).attr('sqtmdt-id'),af_id: $(this).attr('af-id'), sqtmdt_seq: $(this).find(".index3").text()})
		$this->m_seq->sqtmdt_qt_seq = $this->input->post("sqtmdt_seq");
		$this->m_seq->sqtmdt_id = $this->input->post("sqtmdt_id");
		$this->m_seq->af_id = $this->input->post("af_id");
		$type = $this->input->post("sqtmdt_type");
		print_r( $this->input->post());
/*		$Seq = $_POST['Seq'];
		$af_id = $_POST['af_id'];
		$sa_id = $_POST['sa_id'];
		$type = $_POST['type'];
		$smdt_id = $_POST['smdt_id'];

		if($Seq!=NULL){
		$i=1;
		foreach($Seq as $v) {
		$this->m_seq->sqtmdt_id=$v;
		$this->m_seq->sqtmdt_qt_seq=$i;*/
		$this->m_seq->updateSeqQT($type);
		echo $this->m_seq->db->last_query();

		//$i++;
		//}
		$this->m_seq->day_up=date('Y-m-d');
		//$this->m_seq->af_id = $af_id;
		$this->m_seq->updateDay();
		//}
		//redirect($this->config->item('amp_path').'c_sequen_weight/showSequenQT/'.$smdt_id."/".$sa_id."/".$type."/".$af_id, 'refresh');
	}
	
	public function saveSeqSA(){
		//echo $this->input->post("sa_id")." ".$this->input->post("sa_seq");
		$this->m_seq->sa_seq = $this->input->post("sa_seq");
		$this->m_seq->sa_id = $this->input->post("sa_id");
		$this->m_seq->af_id = $this->input->post("af_id");
		//if($Seq!=NULL){
		//$i=1;
		/*foreach($Seq as $v) {
		$this->m_seq->sa_id=$v;

		$this->m_seq->sa_seq=$i;
		$this->m_seq->updateSeqSecAll();

		$i++;
		}*/
		$this->m_seq->updateSeqSecAll();
		$this->m_seq->day_up=date('Y-m-d');
		//$this->m_seq->af_id = $af_id;
		$this->m_seq->updateDay();
		
		//redirect($this->config->item('amp_path').'c_sequen_weight/showSequenSA/'.$af_id, 'refresh');
	}
	
	public function saveSeqSubSA(){

		$this->m_seq->smdt_seq = $this->input->post("smdt_seq");
		$this->m_seq->smdt_id = $this->input->post("smdt_id");
		$this->m_seq->af_id = $this->input->post("af_id");

		//$Seq = $_POST['Seq'];
		//$af_id = $_POST['af_id'];
		//$sa_id = $_POST['sa_id'];
		//if($Seq!=NULL){
		//$i=1;
		//foreach($Seq as $v) {
		//$this->m_seq->smdt_id=$v;
		//$this->m_seq->smdt_seq=$i;
		$this->m_seq->updateSeqSubSecAll();
		//$i++;
		//}
		$this->m_seq->day_up=date('Y-m-d');
		//$this->m_seq->af_id = $af_id;
		$this->m_seq->updateDay();
		//}
		//redirect($this->config->item('amp_path').'c_sequen_weight/showSequenSubSA/'.$sa_id."/".$af_id, 'refresh');
	}
}
