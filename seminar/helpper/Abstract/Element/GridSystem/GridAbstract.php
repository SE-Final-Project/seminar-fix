<?php

abstract class GridAbstract
{
    protected $str = "<div class='";
    protected $attr = array();

    abstract public function xs($i = 0);
    abstract public function sm($i = 0);
    abstract public function md($i = 0);
    abstract public function lg($i = 0);

    abstract public function offset_xs($i = 0);
    abstract public function offset_sm($i = 0);
    abstract public function offset_md($i = 0);
    abstract public function offset_lg($i = 0);

    abstract public function pull_xs($i = 0);
    abstract public function pull_sm($i = 0);
    abstract public function pull_md($i = 0);
    abstract public function pull_lg($i = 0);

    abstract public function push_xs($i = 0);
    abstract public function push_sm($i = 0);
    abstract public function push_md($i = 0);
    abstract public function push_lg($i = 0);

    abstract public function otherattribute($attr = array());
    
    public function __toString() {
        
        if(isset($this->attr['class'])){
            $this->str .= $this->attr['class']."' ";
        }else{
            $this->str = trim($this->str)."' ";
        }
        foreach ($this->attr as $index => $value){
            if($index != "class"){
                $this->str .= "$index='$value' ";
            }
        }
        return $this->str .= " >";
    }



}