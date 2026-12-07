<?php
include_once("Da_pokemon.php");
class M_pokemon extends Da_pokemon {
	function __construct() {
		parent::__construct();
	}
	function get_all(){
			$sql = "SELECT * 
				FROM test.poke_trainer 
				LEFT OUTER JOIN test.poke_gym
				ON poke_trainer.tn_id = poke_gym.gym_tn_id
				LEFT OUTER JOIN test.poke_mypokemon
				ON poke_trainer.tn_id = poke_mypokemon.mp_tn_id";
		$query = $this->db_poke->query($sql);
		return $query;	
	}
} // end class M_sms_person
?>
