<?php

class GridDandilion extends GridAbstract
{

    public function xs($i = 0)
    {
        return $this;
    }

    public function sm($i = 0)
    {
        return $this;
    }

    public function md($i = 0)
    {
        if($i >= 1 && $i <= 3){
            $t = 1;
        }else if($i >= 4 && $i <= 6){
            $t = 2;
        }else if($i >= 7 && $i <= 9){
            $t = 3;
        }else if($i >= 10 && $i <= 12){
            $t = 4;
        }
        $this->str .= "grid_$t ";
        return $this;
    }

    public function lg($i = 0)
    {
        return $this;
    }

    public function offset_xs($i = 0)
    {
        return $this;
    }

    public function offset_sm($i = 0)
    {
        return $this;
    }

    public function offset_md($i = 0)
    {
        return $this;
    }

    public function offset_lg($i = 0)
    {
        return $this;
    }

    public function pull_xs($i = 0)
    {
        return $this;
    }

    public function pull_sm($i = 0)
    {
        return $this;
    }

    public function pull_md($i = 0)
    {
        return $this;
    }

    public function pull_lg($i = 0)
    {
        return $this;
    }

    public function push_xs($i = 0)
    {
        return $this;
    }

    public function push_sm($i = 0)
    {
        return $this;
    }

    public function push_md($i = 0)
    {
        return $this;
    }

    public function push_lg($i = 0)
    {
        return $this;
    }

    public function get($attr = array())
    {
        if(isset($attr['class'])){
            $this->str .= $attr['class']."' ";
        }else{
            $this->str = trim($this->str)."' ";
        }
        foreach ($attr as $index => $value){
            if($index != "class"){
                $this->str .= "$index='$value' ";
            }
        }
        return $this->str.">";
    }
}