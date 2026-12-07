<?php
require_once(__DIR__."/../Template/temp1.php");
require_once(__DIR__."/Layout_interface.php");
class DandilionLayout02 extends Temp1 implements Layout_interface {
    public function __construct() {
        parent::__construct();
    }

    public function close_template_struct() {
        include('Layoutfile/DandilionBottom01.php');
    }

    public function open_template_struct() {
        include('Layoutfile/DandilionTop01.php');
    }

}
