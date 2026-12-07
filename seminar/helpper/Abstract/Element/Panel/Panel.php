<?php
require_once(__DIR__ . "/../Element.php");
require_once(__DIR__."/Panel_head_color.php");
require_once(__DIR__."/Panel_option.php");
abstract class Panel extends Element implements Panel_head_color,  Panel_option
{
    public function __construct() {
        parent::__construct();
    }
    
    public $attr_panel = array();
    public $color = "";
    public $def_class = "";
    public $collapse = "";
    public $padding = "";
    public $tools = "";
    public $have_tools = false;
    public $head;
    public $body;
    public $title = "";

    public function otherattribute($attr = array()){
        $this->attr_panel = $attr;
        return $this;
    }
    
    public function set_title($str=""){
        $this->title = $str;
        return $this;
    }
    
    abstract function get_head($attr = array());
    
    abstract function open_body($attr = array());
    abstract function close_body();
    
    abstract function close_panel();

    public function __toString() {
        $this->attr($this->attr_panel);
        $this->attr(array("class" => $this->def_class." ".$this->color));
        return $this->get_open_tag();
    }
}

?>
