<?php
require_once(__DIR__."/Tabs.php");
class Taps_temp1 extends Tabs {
    
    protected static $num_for_script = 0;
    
    function __construct() {
        $this->tab_color = "";
        return $this;
    }

    
    public function close_struct() {
        $i = static::$num_for_script;
        static::$num_for_script++;
        return "</div>"
        . '<script>
            $(document).ready(function(){
                $("#da-ex-tabs-plain'.$i.'").tabs();
                    
            });
        </script>';
    }

    public function get_close_tab($i = 0) {
        return "</div>";
    }

    public function get_open_tab($i = 0) {
        if($this->active != $i){
            return '<div id="'.$this->tabs[$i]["reference"].'">';
        }else{
            return '<div id="'.$this->tabs[$i]["reference"].'">';
        }
        
    }

    public function get_struct() {
        $str = "";
        foreach ($this->tabs as $index => $row){
            if($index != $this->active){
                $str .= '<li><a href="#'.$row['reference'].'">'.$row['name'].'</a></li>';
            }else{
                $str .= '<li><a href="#'.$row['reference'].'">'.$row['name'].'</a></li>';
            }
            
        }
        return '<div id="da-ex-tabs-plain'.(static::$num_for_script).'">
                    <ul>
                        '.$str.'
                    </ul>';
    }

    public function blue() {
        return $this;
    }

    public function green() {
        return $this;
    }

    public function pink() {
        return $this;
    }

    public function teal() {
        return $this;
    }

}
