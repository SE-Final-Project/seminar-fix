<?php
require_once(__DIR__."/Element/Element.php");
require_once(__DIR__."/Element/Form.php");
require_once(__DIR__."/Element/Form_Group.php");
require_once(__DIR__."/Element/Label.php");
require_once(__DIR__."/Element/Input.php");
require_once(__DIR__."/Element/Textarea.php");
//require_once(__DIR__."/Element/Panel.php");
require_once(__DIR__."/Element/Panel/Panel_temp1.php");
require_once(__DIR__."/Element/Panel/Panel_temp2.php");
require_once(__DIR__."/Element/Panel/Panel_temp3.php");
require_once(__DIR__."/Element/Table.php");
require_once(__DIR__."/Element/Panel_Head.php");
require_once(__DIR__."/Element/Panel_Content.php");
require_once(__DIR__."/Element/Body.php");
require_once(__DIR__."/Element/Modal.php");
require_once(__DIR__."/Element/Nav.php");
require_once(__DIR__."/Element/Nav_Brand.php");
require_once(__DIR__."/Element/Nav_Listmenu_Button.php");
require_once(__DIR__."/Element/Nav_Logo_Area.php");
require_once(__DIR__."/Element/Row.php");
require_once(__DIR__."/Element/GridSystem/GridBootstrap.php");
require_once(__DIR__."/Element/GridSystem/GridDandilion.php");
require_once(__DIR__."/Element/Button/Button_bootstrap.php");
require_once(__DIR__."/Element/Button/Button_dandilion.php");
//
require_once(__DIR__."/Element/Table.php");
require_once(__DIR__."/Element/Tr.php");
require_once(__DIR__."/Element/Thead.php");
require_once(__DIR__."/Element/Th.php");
require_once(__DIR__."/Element/Tbody.php");
require_once(__DIR__."/Element/Td.php");
require_once(__DIR__."/Element/DataTable/DataTable_temp1.php");
require_once(__DIR__."/Element/DataTable/DataTable_temp2.php");
require_once(__DIR__."/Element/DataTable/DataTable_temp3.php");
//
require_once(__DIR__."/Element/Tabs/Tabs_temp1.php");
require_once(__DIR__."/Element/Tabs/Tabs_temp2.php");
//
require_once(__DIR__."/Element/MultiFile/Multifile.php");
require_once(__DIR__."/Data_center.php");
abstract class UI_Abstract
{
    protected static $instance; // singleton pattern
    public $form;
    public $form_group;
    public $input;
    public $textarea;
    public $modal;
    public $table;
    public $panel_head;
    public $panel_content;
    public $body;
    public $nav;
    public $nav_brand;
    public $nav_logo_area;
    public $nav_listmenu_button;
    public $label;
    public $row;
    public $col;
    protected $data_center;
    public $breadcrumb = array();
    protected $userdata = array(
                                "display" => false,
                                "username" => "",
                                "info" => "",
                                "img" => ""
                            );
    public $multifile;
            
    function __construct() {
        //
        $this->data_center = new Data_center();
        //
        $this->table = new Table();
        $this->form = new Form();
        $this->label = new Label();
        $this->form_group = new Form_Group();
        //$this->panel = new Panel();
        $this->input = new Input();
        $this->textarea = new Textarea();
        $this->panel_head = new Panel_Head();
        $this->panel_content = new Panel_Content();
        $this->body = new Body();
        $this->nav = new nav();
        $this->nav_brand = new Nav_Brand();
        $this->nav_logo_area = new Nav_Logo_Area();
        $this->button_success = new Button();
        $this->button_cancel = new Button();
        $this->button_clear = new Button();
        $this->row = new Row();
        $this->input = new Input();
        //table
        $this->table = new Table();
        $this->tr = new Tr();
        $this->thead = new Thead();
        $this->th = new Th();
        $this->tbody = new Tbody();
        $this->td = new Td();
        //modal
        $this->modal = new Modal();
    }

    public function data(){
        return $this->data_center;
    }

    public function element(){
        return new Element();
    }

    abstract public function open_table($attr = array());

    abstract public function close_table();

    abstract public function open_thead($attr = array());

    abstract public function close_thead();

    abstract public function open_tbody($attr = array());

    abstract public function close_tbody();

    abstract public function open_tr($attr = array());

    abstract public function close_tr();

    abstract public function open_th($attr = array());

    abstract public function close_th();

    abstract public function open_td($attr = array());

    abstract public function close_td();

    abstract public function open_label($attr = array());

    abstract public function close_label();

    abstract public function open_form($attr = array());

    abstract public function close_form();

    abstract public function open_form_group($attr = array());

    abstract public function close_form_group();

    abstract public function create_input($attr = array());
    
    abstract public function create_textarea($attr = array(),$value="");

    abstract public function panel();

    abstract public function open_body($attr = array());

    abstract public function close_body();

    abstract public function open_nav($attr = array());

    abstract public function close_nav();

    abstract public function open_nav_brand($attr = array());

    abstract public function close_nav_brand();

    abstract public function create_listmenu_button();

    abstract public function open_nav_logo_area($attr = array());

    abstract public function close_nav_logo_area();

    abstract public function open_content();

    abstract public function close_content();

    abstract public function open_container();

    abstract public function close_container();

    abstract public function open_sidebar();

    abstract public function close_sidebar();

    abstract public function open_sidebar_menu();

    abstract public function close_sidebar_menu();

    abstract public function open_sidebar_submenu($icon = "", $name = "");

    abstract public function close_sidebar_submenu();

    abstract public function create_sidebar_submenu($name = "",$action="");

    abstract public function create_sidebar_menu($icon = "", $name = "",$action="");

    abstract public function open_nav_toolbar();

    abstract public function close_nav_toolbar();

    abstract public function create_nav_toolbar($icon = "", $action = "");

    abstract public function open_nav_toolbar_with_submenu($icon = "", $title = "");

    abstract public function close_nav_toolbar_with_submenu();

    abstract public function create_nav_toolbar_submenu($name="",$action="");

    abstract public function create_nav_logo($img_url="",$action="#");

    abstract public function create_user_info();

    abstract public function load_css($url="");

    abstract public function load_script($url="");

    abstract public function get_breadcrump();

    abstract public function open_row($attr = array());

    abstract public function close_row();

    abstract public function grid();

    abstract public function close_grid();
    
    abstract public function button();
    
    abstract public function close_button();
    
    abstract public function panel_tools();
    
    abstract public function tab();
    
    abstract public function open_modal($attr=array());
    
    abstract public function close_modal();
    
    abstract public function datatable();

    public function open_head(){
        return "<head>";
    }
    
    public function close_head(){
        return "</head>";
    }
    
    public function open_html(){
        return "<html>";
    }
    
    public function close_html(){
        return "</html>";
    }

    public function add_breadcrumb($breadcrumb = array()) {
        array_push($this->breadcrumb, $breadcrumb);
    }

    public static function get_instance()
    {
        if (null === static::$instance) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    public function set_userdata($img="",$username = "",$info = ""){
        $this->userdata["username"] = $username;
        $this->userdata["info"] = $info;
        $this->userdata["img"] = $img;
        $this->userdata['display'] = true;
    }

    public function display_userdata($bool = true){
        if($bool == true){
            $this->userdata['display'] = true;
        }else if($bool == false){
            $this->userdata['display'] = false;
        }
    }
    
    public function load_plugin($url = ""){
        $str = "";
        if($this->multifile){
            $str .= "<script type=\"text/javascript\" src=\"$url"."template/plugin/jQuery.MultiFile.min.js\"></script>";
        }
        return $str;
    }
    
    public function set_multifile($b=true){
        $this->multifile = $b;
    }
    
    public function create_multifile(){
        return new Multifile();
    }
}

?>
