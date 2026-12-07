<?php
require_once(__DIR__ . "/../Abstract/UI_Abstract.php");

class Temp3 extends UI_Abstract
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
          "class" => "table"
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
      $this->thead->attr(array(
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
      $this->tbody->attr(array(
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
      $this->tr->attr(array(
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
      $this->th->attr(array(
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
      $this->td->attr(array(
          "class" => ""
      ));
      return $this->td->get_open_tag();
    }

    public function close_td(){
      return $this->td->get_close_tag();
    }


    public function open_label($attr = array())
    {
        // TODO: Implement open_label() method.
    }

    public function close_label()
    {
        // TODO: Implement close_label() method.
    }

    public function open_form($attr = array())
    {
        $this->form = new Form();
        $this->form->attr($attr);
        $this->form->attr(array("class" => "j-forms"));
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
        $this->form_group->attr(array(
            "class" => "form-group"
        ));
        return $this->form_group->get_open_tag();
    }

    public function close_form_group()
    {
        return $this->form_group->get_close_tag();
    }

    public function create_input($attr = array())
    {
      $this->input = new Input();
      $this->input->attr($attr); 
      $this->input->attr(array(
          "class" => "form-control"
      ));
      return $this->input->get_open_tag();
    }
    
    public function create_textarea($attr = array(),$value="")
    {
        $this->textarea = new Textarea();
        $this->textarea->attr($attr); 
        $this->textarea->attr(array(
            "class" => "form-control"
        ));
        return $this->textarea->get_open_tag().$value.$this->textarea->get_close_tag();
    }

    public function panel()
    {
        return new Panel_temp3();
    }

    public function open_body($attr = array())
    {
        $this->body = new Body();
        $this->body->attr($attr); 
        $this->body->attr(array(
            "class" => "leftbar-view"
        ));
        return $this->body->get_open_tag();
    }

    public function close_body()
    {
        return $this->body->get_close_tag();
    }

    public function open_nav($attr = array())
    {
        $this->nav = new Nav();
        $this->nav->attr($attr); 
        $this->nav->attr(array(
            "class" => "topbar clearfix"
        ));
        return $this->nav->get_open_tag();
    }

    public function close_nav()
    {
        return $this->nav->get_close_tag();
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
        return "<li><span class=\"left-toggle-switch\"><i class=\"zmdi zmdi-menu\"></i></span></li>";
    }

    public function open_nav_logo_area($attr = array())
    {
        $this->nav_logo_area = new Nav_Logo_Area();
        $this->nav_logo_area->attr($attr); 
        $this->nav_logo_area->attr(array(
            "class" => "topbar-left pull-left"
        ));
        return $this->nav_logo_area->get_open_tag() . "<div class=\"clearfix\">
                <ul class=\"left-branding pull-left clickablemenu ttmenu dark-style menu-color-gradient\">";
    }

    public function close_nav_logo_area()
    {
        return "</ul></div>" . $this->nav_logo_area->get_close_tag();
    }

    public function open_content()
    {
        // TODO: Implement open_content() method.
    }

    public function close_content()
    {
        // TODO: Implement close_content() method.
    }

    public function open_container()
    {
        $str = $this->get_breadcrump();
        return "<section class=\"main-container\"><div class=\"container-fluid\">".$str;
    }

    public function close_container()
    {
        return "</div></section>";
    }

    public function open_sidebar()
    {
        $str = $this->create_user_info();
        return "<aside class=\"leftbar\"><div class=\"left-aside-container\">$str";
    }

    public function close_sidebar()
    {
        return "</div></aside>";
    }

    public function open_sidebar_menu()
    {
        return "<ul class=\"list-accordion tree-style\">";
    }

    public function close_sidebar_menu()
    {
        return "</ul>";
    }

    public function open_sidebar_submenu($icon = "", $name = "")
    {
        return "<li>
                    <a href=\"#\"><i class=\"ti $icon\"></i><span class=\"list-label\">$name</span></a>
                    <ul>";
    }

    public function close_sidebar_submenu()
    {
        return "</ul></li>";
    }

    public function create_sidebar_submenu($name = "", $action = "")
    {
        return "<li><a href=\"$action\">$name</a></li>";
    }

    public function create_sidebar_menu($icon = "", $name = "", $action = "")
    {
        return "<li><a href=\"$action\"><i class=\"$icon\"></i><span class=\"list-label\">$name</span></a></li>";
    }

    public function open_nav_toolbar()
    {
        return "<div class=\"topbar-right pull-right\">
                  <div class=\"clearfix\">
                    <ul class=\"pull-right top-right-icons\">";
    }

    public function close_nav_toolbar()
    {
        return "</ul></div></div>";
    }

    public function create_nav_toolbar($icon = "", $action = "")
    {
        return "<li><a href=\"$action\" class=\"btn-top-search\"><i class=\"ti $icon\"></i></a></li>";
    }

    public function open_nav_toolbar_with_submenu($icon = "", $title = "")
    {
        return "<li class=\"dropdown apps-dropdown\"><a href=\"#\" class=\"btn-apps dropdown-toggle\" data-toggle=\"dropdown\">
                    <i class=\"ti $icon\"></i></a>
                        <div class=\"dropdown-menu\">
                            <ul class=\"more-apps\">";
    }

    public function close_nav_toolbar_with_submenu()
    {
        return "</ul></div></li>";
    }

    public function create_nav_toolbar_submenu($name = "", $action = "")
    {
        return "<li><a href='$action'><i class=\"ti $icon\"></i>$name</a></li>";
    }

    public function create_nav_logo($img_url = "", $action = "#")
    {
        return "<li>
                    <div class=\"logo\">
                        <a href=\"$action\" title=\"Admin Template\"><img style='height: 58px' src=\"$img_url\" alt=\"logo\"></a>
                    </div>
                </li>";
    }

    public function load_css($url="")
    {
        return "<link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/font-awesome.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/material-design-iconic-font.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/bootstrap.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/animate.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/layout.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/components.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/widgets.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/plugins.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/pages.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/bootstrap-extend.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/common.css\">
                <link type=\"text/css\" rel=\"stylesheet\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/responsive.css\">
                <link type=\"text/css\" href=\"".$url."/template/template/v1.0.1/admin_html/assets/fonts/themify-icons/themify-icons.css\" rel=\"stylesheet\">
                ";
    }

    public function load_script($url="")
    {
        return "<script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.js\"></script>
                <!--<script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery-migrate.js\"></script>-->
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/bootstrap.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.ui.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jRespond.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/nav.accordion.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/hover.intent.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/hammerjs.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.hammer.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.fitvids.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/scrollup.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/smoothscroll.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.slimscroll.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.syntaxhighlighter.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/velocity.js\"></script>
                <!--<script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery-jvectormap.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery-jvectormap-world-mill.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery-jvectormap-us-aea.js\"></script>-->
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/smart-resize.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.maskedinput.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.validate.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.form.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/j-forms.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.loadmask.js\"></script>
                <!--<script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/vmap.init.js\"></script>-->
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/apps.js\"></script>
                <script type=\"text/javascript\" src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/prettify.js\" id=\"script-jslibprettifyjs\"></script>
                <link type=\"text/css\" rel=\"stylesheet\" media=\"screen\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/prettify.css\" id=\"stylesheet-cssprettifycss\">
                <link type=\"text/css\" rel=\"stylesheet\" media=\"screen\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/prettify/style.css\" id=\"stylesheet-cssprettifystylecss\">
                <link type=\"text/css\" rel=\"stylesheet\" media=\"screen\" href=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/css/prettify/theme-balupton.css\" id=\"stylesheet-cssprettifythemebaluptoncss\">
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/jquery.dataTables.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/dataTables.responsive.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/dataTables.tableTools.js\"></script>
                <script src=\"".$url."/template/westilo-admin-v1.1/html/01_Full-width-fluid-layout/js/lib/dataTables.bootstrap.js\"></script>";
    }

    
    public function create_user_info()
    {
        if($this->userdata["display"] == true){
            $img = $this->userdata["img"];
            $username = $this->userdata["username"];
            $info = $this->userdata["info"];
            return "<div class=\"user-profile-container\">
                <div class=\"user-profile clearfix\">
                    <div class=\"admin-user-thumb\">
                        <img src='$img' alt=\"admin\">
                    </div>
                    <div class=\"admin-user-info\">
                        <ul>
                            <li><a href=\"#\">$username</a></li>
                            <li><a href=\"#\">$info</a></li>
                        </ul>
                    </div>
                </div>
            </div>";
        }else{
            return "";
        }
    }

    public function get_breadcrump()
    {
        $str = "";
        $index = count($this->breadcrumb);
        if($index != 0){
            foreach($this->breadcrumb as $num => $value){
                if($index-1 != $num){
                    $str .= "<li><a href='".$value['action']."' >".$value['name']."<i class='zmdi zmdi-chevron-right'></i></a></li>";
                }else{
                    $str .= "<li><a href='".$value['action']."' >".$value['name']."</i></a></li>";
                }
            }

            return '<div class="page-header filled full-block light">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <ul class="list-page-breadcrumb">
                                    '.
                                     $str
                                    .'
                                </ul>
                            </div>
                        </div>
                    </div>';
        }else{
            return "";
        }
    }

    public function open_row($attr = array())
    {
        $this->row = new Row();
        $this->row->attr($attr);
        $this->row->attr(array("class" => "row"));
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
        return new ButtonBootstrap();
    }

    public function close_button() {
        return (new ButtonBootstrap)->get_close_tag();
    }
    
    public function panel_tools() {
        return new Panel_tools_temp3();
    }

    public function tab() {
        return new Taps_temp2();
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
        return new DataTable_temp3();
    }

}
