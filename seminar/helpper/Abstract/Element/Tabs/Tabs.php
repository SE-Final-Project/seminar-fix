<?php
require_once(__DIR__."/Tabs_colors.php");
abstract class Tabs implements Tabs_colors {
    public $tabs = Array();
    public $tabs_color = "";
    public $active = 0;
    public function add_tab($name = "",$reference = "",$active = false){
        array_push($this->tabs, array("name" => $name,"reference" => $reference));
        if($active){
            $this->active = count($this->tabs)-1;
        }
        return $this;
    }
    
    public function set_active($i = 0){
        $this->active = $i;
    }

    abstract public function get_struct();
    abstract public function close_struct();
    abstract public function get_open_tab($i = 0);
    abstract public function get_close_tab($i = 0);
}
