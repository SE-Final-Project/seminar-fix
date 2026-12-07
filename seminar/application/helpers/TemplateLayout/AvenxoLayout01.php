<?php
require_once(__DIR__."/../Template/temp2.php");
class AvenxoLayout01 extends Temp2 {
    public function __construct() {
        parent::__construct();
    }
    
    public function close_template_struct() {
        include('Layoutfile/AvenxoBottom01.php');
    }

    public function open_template_struct() {
        include('Layoutfile/AvenxoTop01.php');
    }
    
}
