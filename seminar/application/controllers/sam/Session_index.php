<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Session_index extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

  public function index(){
    $this->load->model($this->config->item("sms_folder")."m_sms_session", "ss");
		//$this->load->model($this->config->item("sms_folder")."m_sms_person", "person");
		// เพิ่มใหม่
		HR_gendate_yeartype_date(date('Y-m-d'),3,$start_date,$end_date);
		list($start_year, $start_month, $start_day) = explode("-", $start_date);
		
		$data["rs_ss"] = $this->ss->get_all('',$start_year);
		
		// $data["rs_ss"] = $this->ss->get_all();
		//test
		//echo $this->ss->db_SMS->last_query(); echo "<br>"; //test

		//echo $this->ss->get_all()->row()->ss_date;
		//$data["m_person"] = $this->person;
		$this->output($this->config->item("sms_folder")."index/v_session_index",$data);
  }



  public function check(){

    $this->load->model($this->config->item("sms_folder")."m_sms_session","ss");
	$this->load->model($this->config->item("sms_folder")."m_sms_group","group");
	$date = $this->input->post('date');
    $group = $this->input->post('group');


		$rs_sq = $this->ss->get_new_date($date);
		//echo $this->bp->db_SMS->last_query(); echo "<br>";

		//$rs_sq = $this->ss->get_all_session($date,$group);

		//$rs_mc = $this->ss->get_all_mc($group);
		//$rs_ps = $this->ss->get_all_person($date);
		/*echo "<script type=\"text/javascript\">";
		echo "$( document ).ready(function () {

			var table = $(\".table\").DataTable({
			paging: true  ,
			searching: true,
			order : [[ 0, \"asc\" ]],
			language: {
				lengthMenu: \"Display _MENU_ records per page\",
				searchPlaceholder: \"Search records\",
				zeroRecords: \"Nothing found - sorry\",
				info: \"Showing page _PAGE_ of _PAGES_\",
				infoEmpty: \"No records available\"
			}

		} );
			});";
		echo "</script>";*/

		//$qu_master = $this->group->get_master_by_group($group)->row_array();
		//echo "<tr class=\"info\"><td colspan=\"2\"><strong>".รายชื่อผู้สัมมนา."</strong></td></tr>";

		if($rs_sq->num_rows()>0){
			//$seq=1;
			foreach($rs_sq->result() as $row){
				//if($row->gp_id == $row->ps_gp_id){

					//echo "<tr class=\"info\">" ;
					//echo "<td colspan='2' >".$row->gp_master_name."."."</td>";
					//echo "</tr>" ;


				echo "<tr>" ;
				echo "<td style=\"text-align:center\">".$row->ps_seq."</td>";
				echo "<td>".$row->ps_name."</td>";
				echo "</tr>";
				//$seq++;
				//}
			}
		}
		//echo "<tr class=\"info\"><td colspan=\"2\"><strong>".รายชื่อพิธีกร."</strong></td></tr>";

	}//end check


	public function check2(){

    $this->load->model($this->config->item("sms_folder")."m_sms_session","ss");
		$rs_sq = $this->ss->get_new_date("2018-01-30")->result();
		$this->data['datamean'] = $rs_sq;
		$ss_date = $this->ss->get_date_year()->result();
		$ss_date2 = $this->ss->get_date_year_2()->result();
		$ss_date3 = $this->ss->get_date_year_3()->result();
		$ss_date4 = $this->ss->get_date_year_4()->result();
		$ss_date5 = $this->ss->get_date_year_5()->result();
		$ss_date6 = $this->ss->get_date_year_6()->result();
		$ss_date7 = $this->ss->get_date_year_7()->result();
		$ss_date8 = $this->ss->get_date_year_8()->result();
		$ss_date9 = $this->ss->get_date_year_9()->result();
		$ss_date10 = $this->ss->get_date_year_10()->result();
		$ss_date11 = $this->ss->get_date_year_11()->result();
		$this->data['ss_date_1'] = $ss_date;
		$this->data['ss_date_2'] = $ss_date2;
		$this->data['ss_date_3'] = $ss_date3;
		$this->data['ss_date_4'] = $ss_date4;
		$this->data['ss_date_5'] = $ss_date5;
		$this->data['ss_date_6'] = $ss_date6;
		$this->data['ss_date_7'] = $ss_date7;
		$this->data['ss_date_8'] = $ss_date8;
		$this->data['ss_date_9'] = $ss_date9;
		$this->data['ss_date_10'] = $ss_date10;
		$this->data['ss_date_11'] = $ss_date11;
		echo json_encode($this->data);
		//echo "<tr class=\"info\"><td colspan=\"2\"><strong>".รายชื่อพิธีกร."</strong></td></tr>";

	}//end check
	public function check3(){

		$this->load->model($this->config->item("sms_folder")."m_sms_session","ss");
		$ss_date = $this->ss->get_date_year()->result();
		$ss_date2 = $this->ss->get_date_year_2()->result();
		$ss_date3 = $this->ss->get_date_year_3()->result();
		$ss_date4 = $this->ss->get_date_year_4()->result();
		$ss_date5 = $this->ss->get_date_year_5()->result();
		$ss_date6 = $this->ss->get_date_year_6()->result();
		$ss_date7 = $this->ss->get_date_year_7()->result();
		$ss_date8 = $this->ss->get_date_year_8()->result();
		$ss_date9 = $this->ss->get_date_year_9()->result();
		$ss_date10 = $this->ss->get_date_year_10()->result();
		$ss_date11 = $this->ss->get_date_year_11()->result();
		$this->data['ss_date_1'] = $ss_date;
		$this->data['ss_date_2'] = $ss_date2;
		$this->data['ss_date_3'] = $ss_date3;
		$this->data['ss_date_4'] = $ss_date4;
		$this->data['ss_date_5'] = $ss_date5;
		$this->data['ss_date_6'] = $ss_date6;
		$this->data['ss_date_7'] = $ss_date7;
		$this->data['ss_date_8'] = $ss_date8;
		$this->data['ss_date_9'] = $ss_date9;
		$this->data['ss_date_10'] = $ss_date10;
		$this->data['ss_date_11'] = $ss_date11;
		echo json_encode($this->data);
		//echo "<tr class=\"info\"><td colspan=\"2\"><strong>".รายชื่อพิธีกร."</strong></td></tr>";

	}//end check




}//end class Ses_controller


// <!--foreach($rs_sq->result() as $row){
  // if($row->ss_date == $date){

  // echo "<tr>" ;
  // echo "<td style=\"text-align:center\">".$row->thm_title."."."</td>";
  // echo "</tr>" ;
  // echo "<tr>" ;
  // echo "<td style=\"text-align:center\">".$row->gp_master_name."</td>";
  // echo "</tr>" ;
  // echo "<tr>" ;
  // echo "<td style=\"text-align:center\">"."พิธีกร"."</td>";
  // echo "</tr>";
  // foreach($re_mc->result() as $row2){
    // echo "<tr>" ;
    // echo "<td style=\"text-align:center\">".$row->ps_name."</td>";
    // echo "</tr>";

  // }//foreach
// }//if $row->ss_date == $date

// }//foreach $rs_sq->result() as $row-->
?>
