<?php
require_once(__DIR__ . "/Button.php");
require_once(__DIR__ . "/Button_size.php");
require_once(__DIR__ . "/Button_color.php");

class ButtonDandilion extends Button implements Button_size,  Button_color
{
    
    function __construct()
    {
        parent::__construct();
        $this->size = "";
        $this->color = "gray";
        $this->classdef = "da-button";
        $this->name_tag = 'button';
        $this->name = "";
    }

    public function danger() {
        $this->color = "red";
        return $this;
    }

    public function extrasmall() {
        $this->size = "small";
        return $this;
    }

    public function info() {
        $this->color = "blue";
        return $this;
    }

    public function large() {
        $this->size = "large";
        return $this;
    }

    public function normal() {
        $this->size = "";
        return $this;
    }

    public function primary() {
        $this->color = "blue";
        return $this;
    }

    public function small() {
        $this->size = "small";
        return $this;
    }

    public function success() {
        $this->color = "green";
        return $this;
    }

    public function warning() {
        $this->color = "orange";
        return $this;
    }

}

?>
