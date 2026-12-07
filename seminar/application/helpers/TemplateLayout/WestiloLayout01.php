<?php
require_once(__DIR__."/../Template/temp3.php");
class WestiloLayout01 extends Temp3 {
    public function __construct() {
        parent::__construct();
    }
    
    public function close_template_struct() {
        include('Layoutfile/WestiloBottom01.php');
    }

    public function open_template_struct() {
        include('Layoutfile/WestiloTop01.php');
    }
    
}
