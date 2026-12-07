<?php
require_once(__DIR__ . "/Button.php");
require_once(__DIR__ . "/Button_size.php");
require_once(__DIR__ . "/Button_color.php");
 
class ButtonBootstrap extends Button implements Button_size,  Button_color
{
    
    
    function __construct()
    {
        parent::__construct();
        $this->size = "";
        $this->color = "btn-default";
        $this->classdef = "btn";
        $this->name_tag = 'button';
        $this->name = "";
    }
    
    public function danger() {
        $this->color = "btn-danger";
        return $this;
    }

    public function extrasmall() {
        $this->size = "btn-xs";
        return $this;
    }

    public function info() {
        $this->color = "btn-info";
        return $this;
    }

    public function large() {
        $this->size = "btn-lg";
        return $this;
    }

    public function normal() {
        $this->size = "";
        return $this;
    }

    public function primary() {
        $this->color = "btn-primary";
        return $this;
    }

    public function small() {
        $this->size = "btn-sm";
        return $this;
    }

    public function success() {
        $this->color = "btn-success";
        return $this;
    }

    public function warning() {
        $this->color = "btn-warning";
        return $this;
    }

}

?>
