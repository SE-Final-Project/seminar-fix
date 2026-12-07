<?php
require_once(__DIR__."/Panel.php");
class Panel_temp2 extends Panel{
    
    function __construct() {
        parent::__construct();
        $this->name_tag = "div";
        $this->def_class = "panel";
        $this->color = "panel-default";
        $this->head = new Element();
        $this->head->name_tag = "div";
        $this->body = new Element();
        $this->body->name_tag = "div";
        $this->padding();
    }
    
    public function blue() {
        $this->color = "panel-blue";
        return $this;
    }
    
    public function pink() {
        $this->color = "panel-pink";
        return $this;
    }
    
    public function green() {
        $this->color = "panel-green";
        return $this;
    }
    
    public function __toString() {
        $this->attr($this->attr_panel);
        $this->attr(array(
                        "class" => $this->def_class." ".$this->color,
                        "data-widget" => "{'draggable' : 'false'}",
                        "data-widget-static"=>''
                    ));
        return $this->get_open_tag();
    }

    public function collapse() {
        $this->have_tools = true;
        $this->collapse = json_encode(array("target" => ".panel-body"));
        return $this;
    }

    public function open_body($attr = array()) {
        $this->body->attr($attr);
        $this->body->attr(array(
            "class" => "panel-body ".$this->padding
        ));
        return $this->body->get_open_tag();
    }

    public function get_head($attr = array()) {
        $this->head->attr($attr);
        $this->head->attr(array(
            "class" => "panel-heading"
        ));
        return $this->head->get_open_tag().$this->title.$this->get_tools().$this->head->get_close_tag();
    }

    public function close_body() {
        return $this->body->get_close_tag();
    }

    public function close_panel() {
        return $this->get_close_tag();
    }

    public function get_tools() {
        if($this->have_tools){
            return '<div class="panel-ctrls button-icon-bg" data-actions-container="" '."data-action-collapse=$this->collapse".' ></div>';
        }else{
            return "";
        }
    }

    public function padding() {
        $this->padding = "";
        return $this;
    }

    public function nopadding() {
        $this->padding = "no-padding";
        return $this;
    }

}
