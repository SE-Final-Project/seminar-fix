<?php
class Navigator {
    private $type_background;
    private $color_code;
    private $image_path;
    private $enable = false;

    public function set_customize($enable){
        $this->enable = $enable;
    }
    
    public function set_background_color($color_code){
        $this->type_background = "color";
        $this->color_code = $color_code;
        return $this;
    }
    public function set_background_image($path){
        $this->type_background = "image";
        $this->image_path = $path;
        return $this;
    }
    public function get_style(){
        if($this->enable){
            switch ($this->type_background){
                case "color" :
                    if(isset($this->color_code)){
                        return 'style="background-color : '.$this->color_code.';"';
                    }else{
                        exit("please config color code !. set ui object ->set_background_color('#color code')");
                    }
                    break;
                case "image" :
                    if(isset($this->image_path)){
                        return 'style="background-image : url('.$this->image_path.');"';
                    }else{
                        exit("please config image path !. set ui object ->set_background_image('image path')");
                    }
                    break;
                default :
                    return "";
            }
        }else{
            return "";
        }
    }
}

class Userinfo {
    public $username="";
    public $firstname="";
    public $lastname="";
    public $detail="";
    public $email="";
    public $phone = "";
    public $picture = "";
}

class Menu {
    public $icon = "";
    public $name = "";
    public $href = "#";
    public $menu = array();
    
    function set_icon($icon) {
        $this->icon = $icon;
        return $this;
    }

    function set_name($name) {
        $this->name = $name;
        return $this;
    }

    function set_href($href) {
        $this->href = $href;
        return $this;
    }

    function add_menu($icon="",$name="",$href="",$attr=array()) {
        $menu = new Menu();
        $menu->set_icon($icon)->set_name($name)->set_href($href);
        array_push($this->menu,$menu);
        return $menu;
    }
}

class Group_menu {
    public $icon = "";
    public $name = "";
    public $menu = array();
    
    function set_icon($icon) {
        $this->icon = $icon;
        return $this;
    }

    function set_name($name) {
        $this->name = $name;
        return $this;
    }

    function add_menu($icon="",$name="",$href="",$attr=array()) {
        $menu = new Menu();
        $menu->set_icon($icon)->set_name($name)->set_href($href);
        array_push($this->menu,$menu);
        return $menu;
    }
}

class Top_menu {
    public $icon = "";
    public $name = "";
    public $href = "#";
    public $group_menu = array();
    
    function set_icon($icon) {
        $this->icon = $icon;
        return $this;
    }

    function set_name($name) {
        $this->name = $name;
        return $this;
    }
    
    function set_href($href) {
        $this->href = $href;
        return $this;
    }
    
    public function add_group_menu($icon="",$name="",$href="",$attr=array()){
        $group_menu = new Group_menu();
        $group_menu->set_icon($icon)->set_name($name);
        array_push($this->group_menu,$group_menu);
        return $group_menu;
    }
}

class Breadcrumb {
    public $icon = "";
    public $name = "";
    public $href = "#";
    
    function __construct($icon, $name, $href) {
        $this->icon = $icon;
        $this->name = $name;
        $this->href = $href;
    }

}

class Data_center {
    public $title = "";
    public $base_url="not setting please setting";
    public $metadata;
    public $system_name = "";
    public $logo_path = "";
    public $top_menu = array(); // Group_menu[]
    public $system_menu = array(); // Group_menu[]
    public $main_menu = array(); // Group_menu[]
    public $footer;
    public $userinfo; // Userinfo
    public $breadcrumb = array(); // Breadcrumb[]
    public $navigator;
    
    function __construct() {
         $this->userinfo = new Userinfo();
         $this->navigator = new Navigator();
         return $this;
    }
    
    public function add_breadcrumb($icon="",$name="",$href="") {
        array_push($this->breadcrumb, new Breadcrumb($icon,$name,$href));
    }
    
    public function add_group_main_menu($icon="",$name="",$href="",$attr=array()){
        $group_menu = new Group_menu();
        $group_menu->set_icon($icon)->set_name($name);
        array_push($this->main_menu,$group_menu);
        return $group_menu;
    }
    
    public function add_top_menu($icon="",$name="",$href="",$attr=array()){
        $top_menu = new Top_menu();
        $top_menu->set_icon($icon)->set_name($name)->set_href($href);
        array_push($this->top_menu,$top_menu);
        return $top_menu;
    }
    
    public function add_group_system_menu($icon="",$name="",$href="",$attr=array()){
        $group_menu = new Group_menu();
        $group_menu->set_icon($icon)->set_name($name);
        array_push($this->system_menu,$group_menu);
        return $group_menu;
    }
    
}
