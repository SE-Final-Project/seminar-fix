<?php
require_once(__dir__."/../Element.php");
require_once(__dir__."/Abstract_Multifile.php");
class Multifile extends Abstruct_Multifile {
    
    public $input;
    public $attr;
    public $preview;
    public $accept;
    public $maxlength;
    public $datamaxsize;
    public $datamaxfile;
    public $base_attr;

    function __construct() {
        $this->input = new Input();
        $this->input->name_tag = "input";
        $this->attr = array();
        $this->base_attr = array(
            "type" => "file",
            "multiple" => "multiple",
            "class" => "multi"
        );
        return $this;
    }
    
    public function __toString() {
        if(isset($this->accept)){
            $this->base_attr = array_merge($this->base_attr,array(
               "accept" => $this->accept
            ));
            
        }
        if(isset($this->maxlength)){
            $this->base_attr = array_merge($this->base_attr,array(
               "maxlength" => $this->maxlength
            ));
        }
        if(isset($this->datamaxsize)){
            $this->base_attr = array_merge($this->base_attr,array(
               "data-maxsize" => $this->datamaxsize
            ));
        }
        if(isset($this->datamaxfile)){
            $this->base_attr = array_merge($this->base_attr,array(
               "data-maxfile" => $this->datamaxfile
            ));
        }
        if(isset($this->preview)){
            $this->base_attr["class"] .= " ".$this->preview;
        }
        $this->input->set_attribute($this->attr,$this->base_attr);
        return $this->input->get_open_tag();
    }

    public function accept($str = "") {
        $this->accept = $str;
        return $this;
    }

    public function maxlength($i = 0) {
        $this->maxlength = $i;
        return $this;
    }

    public function maxsize($byte = 0) {
        $this->datamaxsize = $byte;
        return $this;
    }

    public function otherattribute($attr = array()) {
        $this->attr = $attr;
        return $this;
    }

    public function set_preview($enable = true) {
        if($enable){
            $this->preview = "with-preview";
        }else{
            $this->preview = "";
        }
        return $this;
    }

    public function sumsize($byte = 0) {
        $this->datamaxfile = $byte;
        return $this;
    }

}
