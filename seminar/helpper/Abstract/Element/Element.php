<?php
require_once(__DIR__."/Attribute.php");
class Element
{
    public $name_tag = "";
    public $attr;
    
    function __construct()
    {
        $this->attr = new UiAttribute();
    }

    public function get_open_tag()
    {
        $string = "";
        foreach ($this->attr->array as $index => $value) {
            $string .= $index . '="' . $value . '"';
        }

        return "<" . $this->name_tag . " " . $string . " >";
    }

    public function get_close_tag()
    {
        return "</" . $this->name_tag . ">";
    }
    
    public function attr(){
        switch (func_num_args()) {
            case 1:
                $this->attr_many(func_get_arg(0));
                break;
            case 2:
                $this->attr_one(func_get_arg(0),func_get_arg(1));
                break;
            default:
                break;
        }
        return $this;
    }
    
    private function attr_many($attr =  array()){
        foreach ($attr as $key => $value){
            $this->attr->addAttribute($key,$value);
        }
    }
    
    private function attr_one($attr="",$value=""){
        $this->attr->addAttribute($attr,$value);
    }

}

?>