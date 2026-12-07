<?php
require_once("GridAbstract.php");
class GridBootstrap extends GridAbstract {

    public function xs($i = 0)
    {
        $this->str .= "col-xs-$i ";
        return $this;
    }

    public function sm($i = 0)
    {
        $this->str .= "col-sm-$i ";
        return $this;
    }

    public function md($i = 0)
    {
        $this->str .= "col-md-$i ";
        return $this;
    }

    public function lg($i = 0)
    {
        $this->str .= "col-lg-$i ";
        return $this;
    }

    public function offset_xs($i = 0)
    {
        $this->str .= "col-xs-offset-$i ";
        return $this;
    }

    public function offset_sm($i = 0)
    {
        $this->str .= "col-sm-offset-$i ";
        return $this;
    }

    public function offset_md($i = 0)
    {
        $this->str .= "col-md-offset-$i ";
        return $this;
    }

    public function offset_lg($i = 0)
    {
        $this->str .= "col-lg-offset-$i ";
        return $this;
    }

    public function pull_xs($i = 0)
    {
        $this->str .= "col-xs-pull-$i ";
        return $this;
    }

    public function pull_sm($i = 0)
    {
        $this->str .= "col-sm-pull-$i ";
        return $this;
    }

    public function pull_md($i = 0)
    {
        $this->str .= "col-md-pull-$i ";
        return $this;
    }

    public function pull_lg($i = 0)
    {
        $this->str .= "col-lg-pull-$i ";
        return $this;
    }

    public function push_xs($i = 0)
    {
        $this->str .= "col-xs-push-$i ";
        return $this;
    }

    public function push_sm($i = 0)
    {
        $this->str .= "col-sm-push-$i ";
        return $this;
    }

    public function push_md($i = 0)
    {
        $this->str .= "col-md-push-$i ";
        return $this;
    }

    public function push_lg($i = 0)
    {
        $this->str .= "col-lg-push-$i ";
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
