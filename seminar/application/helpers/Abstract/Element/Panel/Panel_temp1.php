<?php
require_once(__DIR__."/Panel.php");
class Panel_temp1 extends Panel {
    
    function __construct() {
        parent::__construct();
        $this->name_tag = "div";
        $this->def_class = "da-panel";
        $this->color = "";
        $this->head = new Element();
        $this->head->name_tag = "div";
        $this->body = new Element();
        $this->body->name_tag = "div";
        $this->padding();
    }
    
    public function blue() {
        return $this;
    }

    public function pink() {
        return $this;
    }

    public function green() {
        return $this;
    }

    public function collapse() {
        $this->collapse = "collapsible";
        return $this;
    }

    public function open_body($attr = array()) {
        $this->body->attr($attr);
        $this->body->attr(array(
            "class" => "da-panel-content ".$this->padding
        ));
        return $this->body->get_open_tag();
    }

    public function get_head($attr = array()) {
        $this->head->attr($attr);
        $this->head->attr(array(
            "class" => "da-panel-header"
        ));
        return $this->head->get_open_tag()."<span class=\"da-panel-title\">".$this->title."</span>".$this->head->get_close_tag();
    }

    public function close_body() {
        return $this->body->get_close_tag();
    }

    public function close_panel() {
        return $this->get_close_tag();
    }

    public function get_tools() {
        
    }
    
    public function __toString() {
        $this->attr($this->attr_panel);
        $this->attr(array("class" => $this->def_class." ".$this->color." ".$this->collapse));
        return $this->get_open_tag();
    }

    public function padding() {
        $this->padding = "with-padding";
        return $this;
    }

    public function nopadding() {
        $this->padding = "";
        return $this;
    }

}
