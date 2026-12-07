<?php
class UiAttribute {
    public $array = Array();
    public function addAttribute($attr,$value){
        if(isset($this->array[$attr])){
            $this->array[$attr] .= " ".$value;
        }else{
            $this->array[$attr] = $value;
        }
    }
}