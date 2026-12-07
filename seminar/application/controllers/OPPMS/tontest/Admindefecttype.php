<?php
include_once("Oppms_controller.php");
class Admindefecttype extends OPPMs_Controller {
		function __construct(){
			parent:: __construct();
			$this->load->model("OPPMS/tontest/M_admin_defect_type"); 
		}
		
		public function ConfigDefectType(){
			$data['defect'] = $this->M_admin_defect_type->GetAllDefectType();
			$this->output("/OPPMS/tontest/v_admin_defect", $data);
		}
		
		public function InsertDefectType(){
			$this->M_admin_defect_type->dft_number = $this->input->post("dft_number");
			$this->M_admin_defect_type->dft_name = $this->input->post("dft_name");
			$this->M_admin_defect_type->dft_desc = $this->input->post("dft_desc");
			$this->M_admin_defect_type->dft_seq = $this->input->post("dft_seq");
			
			$id = $this->M_admin_defect_type->InsertDefectType();
			$last = $this->M_admin_defect_type->GetDefectType();
			
			foreach($last->result() as $row){
				$id = $row->dft_id;
				$name = $row->dft_name;
				$number = $row->dft_number;
				$desc = $row->dft_desc;
			}
			
			$dft = array(
				"DefectID" => $id,
				"DefectName" => $name,
				"DefectNumber" => $number,
				"DefectDesc" => $desc				
			);
			echo json_encode($dft);
		} 
		
		public function DeleteDefectType(){
			$this->M_admin_defect_type->dft_id = $this->input->post("dft_id");
			$this->M_admin_defect_type->DeleteDefectType();
		}
		
		public function EditDefectType($dft_id){
			$dft_id = $this->input->post('dft_id');
			$dft_number = $this->input->post('dft_number');
			$dft_name = $this->input->post('dft_name');
			$dft_desc = $this->input->post('dft_desc');
		
			$this->M_admin_defect_type->dft_id = $dft_id;
			$this->M_admin_defect_type->dft_number = $dft_number;
			$this->M_admin_defect_type->dft_name = $dft_name;
			$this->M_admin_defect_type->dft_desc = $dft_desc;
			$this->M_admin_defect_type->UpdateDefectType();
			redirect('OPPMS/tontest/Admindefecttype/ConfigDefectType');
		}
}	
?>	