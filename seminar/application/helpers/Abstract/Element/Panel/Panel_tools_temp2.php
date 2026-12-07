<?php
require_once(__DIR__."/Panel_option.php");
class Panel_tools_temp2 implements Panel_option {
    public $collapse = "";
    //data-action-colorpicker=\'\' data-action-refresh-demo=\'{"type": "circular"}\'
    public function collapse() {
        $json = json_encode(array("target" => ".panel-body"));
        $this->collapse = "data-action-collapse=$json";
        return $this;
    }

    public function __toString() {
        return '<div class="panel-ctrls button-icon-bg" data-actions-container="" '.$this->collapse.' ></div>';
    }

}
