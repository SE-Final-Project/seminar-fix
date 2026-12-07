<?php
require_once(__DIR__."/Tabs.php");
class Taps_temp2 extends Tabs {
    
    
    function __construct() {
        $this->tabs_color = "panel-default";
        return $this;
    }

    public function close_struct() {
        return "</div></div></div>";
    }

    public function get_close_tab($i = 0) {
        return "</div>";
    }

    public function get_open_tab($i = 0) {
        if($this->active != $i){
            return '<div class="tab-pane" id="'.$this->tabs[$i]["reference"].'">';    
        }else{
            return '<div class="tab-pane active" id="'.$this->tabs[$i]["reference"].'">';    
        }
        
    }

    public function get_struct() {
        $str = "";
        foreach ($this->tabs as $index => $row){
            if($index != $this->active){
                $str .= '<li><a href="#'.$row['reference'].'" data-toggle="tab">'.$row['name'].'</a></li>';
            }else{
                $str .= '<li class="active"><a href="#'.$row['reference'].'" data-toggle="tab">'.$row['name'].'</a></li>';
            }
            
        }
        return '<div class="panel '.$this->tabs_color.'">
                    <div class="panel-heading">
                        <h2>
                            <ul class="nav nav-tabs">
                                    '.
                                    $str
                                    .'
                            </ul>
                        </h2>
                    </div>
                    <div class="panel-body">
                        <div class="tab-content">';
    }

    public function blue() {
        $this->tabs_color = "panel-blue";
        return $this;
    }

    public function green() {
        $this->tabs_color = "panel-green";
        return $this;
    }

    public function pink() {
        $this->tabs_color = "panel-pink";
        return $this;
    }

    public function teal() {
        $this->tabs_color = "panel-teal";
        return $this;
    }

}
