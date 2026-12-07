<?php 
include_once("Sms_model.php");
class Da_pokemon extends Sms_model {
function __construct() {
	parent::__construct();
}
	public $trainer;
	public $mp_tn_id;
	public $tn_name;
	public $tn_lv;
	public $tn_gender;
	public $tn_dob;
	function show_poke_by_tn_id() {
		$sql = "SELECT * FROM test.poke_mypokemon 
				WHERE poke_mypokemon.mp_tn_id = ".$this->mp_tn_id." ";
		$query = $this->db_poke->query($sql);
		return $query;	
	}
	function add_tner(){
		$sql = "INSERT INTO `poke_trainer`( `tn_name`, `tn_dob`, `tn_gender`, `tn_lv`) VALUES ( ?, ?, ?, ?)";
		$query = $this->db_poke->query($sql, array($this->tn_name, $this->tn_dob, $this->tn_gender, $this->tn_lv));
		return $query;		
	}
}
?>
