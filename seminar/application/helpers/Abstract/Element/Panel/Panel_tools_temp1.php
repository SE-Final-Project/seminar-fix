<?php
require_once(__DIR__."/Panel_option.php");
class Panel_tools_temp1 implements Panel_option {
    public $collapse = "";
    //data-action-colorpicker=\'\' data-action-refresh-demo=\'{"type": "circular"}\'
    public function collapse() {
        return $this;
    }

    public function __toString() {
        return "";
    }

}
