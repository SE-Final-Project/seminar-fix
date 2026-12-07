<?php
require_once(__DIR__ . "/../Element.php");

class Button extends Element{
    
    public $name = "";
    public $size = "";
    public $color = "";
    public $classdef = "";
    public $attr_button = array();
    
    function __construct()
    {
        parent::__construct();
        $this->name_tag = 'button';
    }
    
    function text($name){
        $this->name = $name;
        return $this;
    }

    public function otherattribute($attr = array()){
        $this->attr_button = $attr;
        return $this;
    }
    
    public function __toString() {
        $this->attr($this->attr_button);
        $this->attr(array("class" => "$this->classdef $this->color $this->size"));
        return $this->get_open_tag().$this->name.$this->get_close_tag();
    }

}
