<?php
require_once(__DIR__."/Panel.php");
class Panel_temp3 extends Panel{
    
    function __construct() {
        parent::__construct();
        $this->name_tag = "div";
        $this->def_class = "widget-wrap";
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
        $this->have_tools = true;
        $this->collapse = '<li class="widget-toggle"  ><a href="#"><i class="zmdi zmdi-chevron-down" style="margin: 30%;" ></i></a></li>';
        return $this;
    }

    public function open_body($attr = array()) {
        $this->body->attr($attr);
        $this->body->attr(array(
            "class" => "widget-content"
        ));
        return "<div class=\"widget-container\">".$this->body->get_open_tag();
    }

    public function get_head($attr = array()) {
        $this->head->attr($attr);
        $this->head->attr(array(
            "class" => "widget-header block-header margin-bottom-0 clearfix"
        ));
        return $this->head->get_open_tag()."<div class='pull-left'>".$this->title."</div>".$this->get_tools().$this->head->get_close_tag();
    }

    public function close_body() {
        return $this->body->get_close_tag()."</div>";
    }

    public function close_panel() {
        return $this->get_close_tag();
    }

    public function get_tools() {
        if($this->have_tools){
            return '<div class="pull-right w-action">
                        <ul class="widget-action-bar">
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="zmdi zmdi-more" style="padding: 25%;" ></i></a>
                                <ul class="dropdown-menu">'.
                                $this->collapse
                                .'</ul>
                            </li>
                        </ul>
                    </div>';
        }else{
            return "";
        }
    }

    public function padding() {
        $this->padding = "";
        return $this;
    }

    public function nopadding() {
        $this->padding = "";
        return $this;
    }

}
