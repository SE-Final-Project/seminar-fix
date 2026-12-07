<?php
include_once("Da_james_show.php");

class M_james_show extends Da_james_show {

	function show(){
		
		$sql = "SELECT poke_mypokemon.mp_tn_id, poke_trainer.tn_name, poke_pokemon.pm_name
				FROM poke_trainer
				INNER JOIN poke_mypokemon
				ON poke_mypokemon.mp_tn_id=poke_trainer.tn_id
				INNER JOIN poke_pokemon
				ON poke_mypokemon.mp_pm_id=poke_pokemon.pm_id
				WHERE poke_mypokemon.mp_active = 'Y'";
				
		$query = $this->test->query($sql);
		return $query;
	}
}
?>

