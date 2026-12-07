<?php
   
    include_once('Oppms_model.php');
	class M_58160680 extends OPPMS_Model {
		function getallgym() {
			$sql = "SELECT gym_id,gym_name,gym_tn_id,gym_pl_id
					FROM ".$this->oppms->database.".poke_gym order by gym_pl_id";
			$result = $this->oppms->query($sql);
			return $result;
		}
		
	}
?>



