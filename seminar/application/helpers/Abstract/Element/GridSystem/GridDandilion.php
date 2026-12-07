<?php
require_once("GridAbstract.php");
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
            $this->str = "25%";
        }else if($i >= 4 && $i <= 6){
            $this->str = "50%";
        }else if($i >= 7 && $i <= 9){
            $this->str = "75%";
        }else if($i >= 10 && $i <= 12){
            $this->str = "100%";
        }
        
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

    public function otherattribute($attr = array())
    {
        $this->attr = $attr;
        return $this;
    }
    
    public function __toString() {
        return "<div style='width: ".$this->str.";'>";
    }

}