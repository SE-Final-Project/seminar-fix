<?php
/* SE seminar and assess management system
 * Create by: 
 * Date: 
 */

include_once("Amis_model.php");
class Da_sms_summary extends Amis_model{
	
	
    public function __construct(){
      	parent::__construct();
    }//__construct
	
	function update_mc(){
		$sql = "UPDATE `amis_collegian`  
				LEFT JOIN amis_mc  
				ON mc_id = col_mc_id
				LEFT JOIN amis_mc_p1
				ON mc_1 = mc1_id
				LEFT JOIN amis_mc_p2
				ON mc_2 = mc2_id
				SET mc1_1 = ? ,mc1_2 = ? ,mc1_3 = ? ,mc1_4 = ? ,mc1_5 = ? ,mc2_1 = ?
				WHERE col_ps_id = ? AND mc_t = ? ";
				
		$this->db->query($sql, array($this->mc1_1, $this->mc1_2, $this->mc1_3, $this->mc1_4, $this->mc1_5, $this->mc2_1,$this->col_ps_id,$this->mc_t));
		
	}
	function update_pre(){
		$sql = "UPDATE `amis_collegian`  
				LEFT JOIN amis_pre
				ON pres_id = col_pres_id
				LEFT JOIN amis_pre_p1
				ON pres_1 = pre1_id
				LEFT JOIN amis_pre_p2
				ON pres_2 = pre2_id
				LEFT JOIN amis_pre_p3
				ON pres_3 = pre3_id
                LEFT JOIN amis_pre_p4
				ON pres_4 = pre4_id
                LEFT JOIN amis_pre_p5
				ON pres_5 = pre5_id
				SET pre1_1 = ? ,pre1_2 = ? ,pre2_1 = ? ,pre2_2 = ? ,pre2_3 = ? ,pre2_4 = ?
				,pre3_1 = ?,pre3_2 = ? ,pre3_3 = ? ,pre3_4 = ? ,pre3_5 = ? ,pre4_1 = ? ,pre5_1 = ? ,col_status = 'Y'
				WHERE col_ps_id = ? AND pres_t = ? ";
				
		$this->db->query($sql, array($this->pre1_1, $this->pre1_2, $this->pre2_1, 
		$this->pre2_2, $this->pre2_3, $this->pre2_4,$this->pre3_1,$this->pre3_2,$this->pre3_3,$this->pre3_4
		,$this->pre3_5,$this->pre4_1,$this->pre5_1,$this->col_ps_id,$this->pres_t));
		
	}
	function update_adv(){
		$sql = "UPDATE `amis_collegian`  
				LEFT JOIN amis_adviser
				ON adv_id = col_adv_id
				LEFT JOIN amis_adv_p1
				ON adv_1 = adp1_id
				LEFT JOIN amis_adv_p2
				ON adv_2 = adp2_id
				LEFT JOIN amis_adv_p3
				ON adv_3 = adp3_id
				SET adp1_1 = ? ,adp1_2 = ? ,adp1_3 = ? ,adp1_4 = ? ,adp1_5 = ? ,adp2_1 = ? 
				,adp2_2 = ? ,adp2_3 = ? ,adp2_4 = ? ,adp2_5 = ? ,adp2_6 = ? ,adp2_7 = ? 
				,adp2_8 = ? ,adp2_9 = ? ,adp2_10 = ? ,adp3_1 = ? ,col_status = 'Y'
				WHERE col_ps_id = ? AND col_adv_id != ' '" ;
				
		$this->db->query($sql, array($this->adp1_1, $this->adp1_2, $this->adp1_3, $this->adp1_4, $this->adp1_5
		, $this->adp2_1,$this->adp2_2,$this->adp2_3, $this->adp2_4, $this->adp2_5, $this->adp2_6, $this->adp2_7
		, $this->adp2_8, $this->adp2_9, $this->adp2_10, $this->adp3_1, $this->col_ps_id));
		
	}
}//end class Da_sms_summary

?>