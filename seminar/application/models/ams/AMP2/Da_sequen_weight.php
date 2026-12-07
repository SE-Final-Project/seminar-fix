<?php

include_once("Amis_model.php");

class Da_sequen_weight extends Amis_model {		
	
	// PK is QRQ_ID
	
	public $qt_id;
	public $qt_seq;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	
	
}	 //=== end class Da_gen_questionrq
?>