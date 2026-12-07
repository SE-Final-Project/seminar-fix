<?php
require_once(__DIR__."/../Abstract/UI_Abstract.php");

class Temp1 extends UI_Abstract
{

    public function __construct()
    {
        parent::__construct();
    }
    
    public function open_table($attr = array())
    {
      $this->table = new Table();
      $this->table->attr($attr);
      $this->table->attr(array(
          "class" => "da-table"
      ));
      return $this->table->get_open_tag();
    }

    public function close_table()
    {
      return $this->table->get_close_tag();
    }

    public function open_thead($attr = array()){
      $this->thead = new Thead();  
      $this->thead->attr($attr);
      $this->thead->attr( array(
          "class" => ""
      ));
      return $this->thead->get_open_tag();
    }

    public function close_thead(){
      return $this->thead->get_close_tag();
    }

    public function open_tbody($attr = array()){
      $this->tbody = new Tbody();
      $this->tbody->attr($attr);
      $this->tbody->attr( array(
          "class" => ""
      ));
      return $this->tbody->get_open_tag();
    }

    public function close_tbody(){
      return $this->tbody->get_close_tag();
    }

    public function open_tr($attr = array()){
      $this->tr = new Tr();
      $this->tr->attr($attr);
      $this->tr->attr( array(
          "class" => ""
      ));
      return $this->tr->get_open_tag();
    }

    public function close_tr(){
      return $this->tr->get_close_tag();
    }

    public function open_th($attr = array()){
      $this->th = new Th();
      $this->th->attr($attr);
      $this->th->attr( array(
          "class" => ""
      ));
      return $this->th->get_open_tag();
    }

    public function close_th(){
      return $this->th->get_close_tag();
    }

    public function open_td($attr = array()){
      $this->td = new Td();
      $this->td->attr($attr);
      $this->td->attr( array(
          "class" => ""
      ));
      return $this->td->get_open_tag();
    }

    public function close_td(){
      return $this->td->get_close_tag();
    }

    public function panel()
    {
        return new Panel_temp1();
    }

    public function create_input($attr = array())
    {
        $this->input = new Input();
        $this->input->attr($attr);
        $this->input->attr( array(
            
        ));
        return $this->input->get_open_tag();
    }
    
    public function create_textarea($attr = array(),$value="")
    {
        $this->textarea = new Textarea();
        $this->textarea->attr($attr);
        $this->textarea->attr( array(
            
        ));
        return $this->textarea->get_open_tag().$value.$this->textarea->get_close_tag();
    }

    public function open_form($attr = array())
    {
        $this->form = new Form();
        $this->form->attr($attr);
        $this->form->attr( array(
            "class" => "da-form"
        ));
        return $this->form->get_open_tag();
    }

    public function close_form()
    {
        return $this->form->get_close_tag();
    }

    public function open_form_group($attr = array())
    {
        $this->form_group = new Form_Group();
        $this->form_group->attr($attr);
        $this->form_group->attr( array(
            "class" => "da-form-row"
        ));
        return $this->form_group->get_open_tag();
    }

    public function close_form_group()
    {
        return $this->form_group->get_close_tag();
    }

    public function open_label($attr = array())
    {
        $this->label = new Label();
        $this->label->attr($attr);
        $this->label->attr( array());
        return $this->label->get_open_tag();
    }

    public function close_label()
    {
        return $this->label->get_close_tag();
    }

    public function open_body($attr = array())
    {
        $this->body = new Body();
        $this->body->attr($attr);
        $this->body->attr( array());
        return $this->body->get_open_tag() . "<div id=\"da-wrapper\" class=\"fluid\">";
    }

    public function close_body()
    {
        return "</div>" . $this->body->get_close_tag();
    }

    public function open_nav($attr = array())
    {
        $this->nav = new Nav();
        $this->nav->name_tag = "div";
        $this->nav->attr($attr);
        $this->nav->attr( array(
            "id" => "da-header"
        ));
        return $this->nav->get_open_tag() . "<div id=\"da-header-top\"><div class=\"da-container clearfix\">";
    }

    public function close_nav()
    {
        $str = $this->get_breadcrump();
        
        return "</div></div><div id=\"da-header-bottom\">
                <!-- Container -->
                <div class=\"da-container clearfix\">
                    <!-- Breadcrumbs -->
                    $str
                </div>
            </div>" . $this->nav->get_close_tag();
    }

    public function open_nav_brand($attr = array())
    {
        // TODO: Implement open_nav_brand() method.
    }

    public function close_nav_brand()
    {
        // TODO: Implement close_nav_brand() method.
    }

    public function create_listmenu_button()
    {
        return "";
    }

    public function open_nav_logo_area($attr = array())
    {
        return "<div id=\"da-logo-wrap\">
                  <div id=\"da-logo\">
                      <div id=\"da-logo-img\">";
    }

    public function close_nav_logo_area()
    {
        return "</div></div></div>";
    }

    public function open_sidebar()
    {
        return "<div id=\"da-sidebar-separator\"></div>
                  <div id=\"da-sidebar\">";
    }

    public function close_sidebar()
    {
        return "</div>";
    }

    public function open_content()
    {
        return "<div id=\"da-content\">
                    <div class=\"da-container clearfix\">";
    }

    public function close_content()
    {
        return "</div></div>";
    }

    public function open_nav_toolbar()
    {
        $str = $this->create_user_info();
        return "<div id=\"da-header-toolbar\" class=\"clearfix\">
                  $str
                  <div id=\"da-header-button-container\">
                  <ul>";
    }

    public function close_nav_toolbar()
    {
        return "</ul></div></div>";
    }

    public function create_nav_toolbar($icon = "", $action = "")
    {
        return "<li class=\"da-header-button\">
                <center style='margin-top: 25%;'>
                  <a href='$action' ><i style='color:white;' class='da-header-button ti $icon' ></i></a>
                </center>
              </li>";
    }

    public function open_sidebar_menu()
    {
        return "<div id=\"da-main-nav\" class=\"da-button-container\"><ul>";
    }

    public function close_sidebar_menu()
    {
        return "</ul></div>";
    }

    public function create_sidebar_menu($icon = "", $name = "",$action="")
    {
        return "<li class=\"\">
                  <a href=\"$action\">
                      <span class=\"da-nav-icon\" style=\"padding: 4%;\">
                          <i class='$icon'></i>
                      </span> $name
                  </a>
              </li>";
    }

    public function open_sidebar_submenu($icon = "", $name = "")
    {
        return "<li>
                <a href=\"#\">
                <span class=\"da-nav-icon\" style='padding: 4%;'>
                  <i class='ti $icon'></i>
                </span>$name</a><ul>";
    }

    public function close_sidebar_submenu()
    {
        return "</ul>";
    }

    public function create_sidebar_submenu($name = "",$action="")
    {
        return "<li><a href=\"$action\">$name</a></li>";
    }

    public function open_container()
    {
        return "<div id=\"da-content-wrap\" class=\"clearfix\">
                	<div id=\"da-content-area\">";
    }

    public function close_container()
    {
        return "</div></div>";
    }

    public function open_nav_toolbar_with_submenu($icon = "", $title = "")
    {
        return "<li class=\"da-header-button\">
                <center style='margin-top: 25%;'>
                  <a><i style='color:white;' class='da-header-button ti $icon' href=\"index.html\"></i></a>
                </center>
                <ul class=\"da-header-dropdown\">
                                        <li>
                                            <span class=\"da-dropdown-sub-title\"></span>
                                            <ul class=\"da-dropdown-sub\">
                                            ";
    }

    public function close_nav_toolbar_with_submenu()
    {
        return "</ul></li></ul></li>";
    }

    public function create_nav_toolbar_submenu($name="",$action="")
    {
        return "<li class=\"read\">
                    <a href=\"$action\">
                        <span class=\"message\">
                            $name
                        </span>
                    </a>
                </li>";
    }

    public function create_nav_logo($img_url="",$action="#")
    {
        return "<a href=\"$action\">
                    <img src=\"$img_url\" >
                </a>";
    }

    public function load_css($url="")
    {
    return "    
                <!-- CSS Reset -->
                <link type=\"text/css\" href=\"$url"."/template/dandelion/HTML/css/bootstrap.css\" rel=\"stylesheet\">
                <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/fonts/themify-icons/themify-icons.css\" rel=\"stylesheet\">
                <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/fonts/font-awesome/css/font-awesome.min.css\" rel=\"stylesheet\">
                <link rel=\"stylesheet\" type=\"text/css\" href=\"$url"."/template/dandelion/HTML/css/reset.css\" media=\"screen\" />
                <!--  Fluid Grid System -->
                <link rel=\"stylesheet\" type=\"text/css\" href=\"$url"."/template/dandelion/HTML/css/fluid.css\" media=\"screen\" />
                <!-- Theme Stylesheet -->
                <link rel=\"stylesheet\" type=\"text/css\" href=\"$url"."/template/dandelion/HTML/css/dandelion.theme.css\" media=\"screen\" />
                <!--  Main Stylesheet -->
                <link rel=\"stylesheet\" type=\"text/css\" href=\"$url"."/template/dandelion/HTML/css/dandelion.css\" media=\"screen\" />
                <!-- Demo Stylesheet -->
                <link rel=\"stylesheet\" type=\"text/css\" href=\"$url"."/template/dandelion/HTML/css/demo.css\" media=\"screen\" />
                <link rel=\"stylesheet\" type=\"text/css\" href=\"$url"."/template/dandelion/HTML/jui/css/jquery.ui.all.css\" media=\"screen\" />
            ";
    }

    public function load_script($url="")
    {
        return "
                <!-- Core JavaScript Files -->
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/js/jquery-1.7.2.min.js\"></script>
                <!-- jQuery-UI JavaScript Files -->
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/jui/js/jquery-ui-1.8.20.min.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/jui/js/jquery.ui.timepicker.min.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/jui/js/jquery.ui.touch-punch.min.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/js/core/dandelion.core.js\"></script>
                <!-- Customizer JavaScript File (remove if not needed) 
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/js/core/dandelion.customizer.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/js/core/dandelion.core.js\"></script>-->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/js/jquery-1.10.2.min.js\"></script>
                <!-- Load jQuery -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/js/jqueryui-1.10.3.min.js\"></script>
                <!-- Load jQueryUI -->
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/js/bootstrap.min.js\"></script>
                <!-- Load Bootstrap -->
                <!-- DataTables Plugin -->
                <script type=\"text/javascript\" src=\"$url"."/template/dandelion/HTML/plugins/datatables/jquery.dataTables.min.js\"></script>
                ";
    }

    public function create_user_info()
    {
        if($this->userdata["display"] == true){
            $img = $this->userdata["img"];
            $username = $this->userdata["username"];
            $info = $this->userdata["info"];
            return "<div id=\"da-user-profile\" style=\"background: url();\">
                        <div id=\"da-user-avatar\">
                            <img src=\"$img\" alt=\"\" />
                        </div>
                        <div id=\"da-user-info\">
                            $username
                            <span class=\"da-user-title\">$info</span>
                        </div>
                    </div>";
        }else{
            return "";
        }
    }

    public function get_breadcrump()
    {
        $str = "";
        $last = count($this->breadcrumb);
        if(count($this->breadcrumb) != 0){
            foreach($this->breadcrumb as $index => $value){
                if($index != $last-1){
                    $str .= "<li><a href='".$value["action"]."'>".$value["name"]."</a></li>";
                }else{
                    $str .= "<li class='active' ><a href='".$value["action"]."'>".$value["name"]."</a></li>";
                }

            }
            return "<div id=\"da-breadcrumb\"><ul>$str</ul></div>";
        }else{
            return "<div id=\"da-breadcrumb\"><ul><li></li></ul></div>";
        }
    }

    public function open_row($attr = array())
    {
        $this->row = new Row();
        $this->row->attr($attr);
        $this->row->attr( array(
            "class" => "row"
        ));
        return $this->row->get_open_tag();
    }

    public function close_row()
    {
        
        return $this->row->get_close_tag();
    }

    public function grid()
    {
        return new GridBootstrap();
    }

    public function close_grid()
    {
        return "</div>";
    }

    public function button() {
        return new ButtonDandilion();
    }

    public function close_button() {
        return (new ButtonDandilion)->get_close_tag();
    }

    public function panel_tools() {
        return new Panel_tools_temp1;
    }

    public function tab() {
        return new Taps_temp1();
    }

    public function close_modal() {
        return $this->modal->get_close_tag();
    }

    public function open_modal($attr = array()) {
        $this->modal = new Modal();
        $this->modal->attr($attr);
        $this->modal->attr(array(
            "class" => "modal fade"
        ));
        return $this->modal->get_open_tag();
    }

    public function datatable() {
        return new DataTable_temp1();
    }

}

?>
