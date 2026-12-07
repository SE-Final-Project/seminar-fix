<?php
require_once(__DIR__."/../Abstract/UI_Abstract.php");

class Temp2 extends UI_Abstract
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


    public function panel()
    {
        return new Panel_temp2();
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

    public function open_form($attr = array())
    {
        $this->form = new Form();
        $this->form->attr($attr); 
        $this->form->attr(array(
            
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
        $this->form_group->attr(array(
            "class" => "form-group"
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
        $this->label->attr(array(
            "class" => "control-label"
        ));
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
        $this->body->attr(array(
            "class" => "animated-content"
        ));
        return $this->body->get_open_tag();
    }

    public function close_body()
    {
        return $this->body->get_close_tag();
    }

    public function open_nav($attr = array())
    {
        $this->nav->attr($attr); 
        $this->nav->attr(array(
            "id" => "topnav",
            "class" => "navbar navbar-fixed-top navbar-indigo",
            "role" => "banner"
        ));
        return $this->nav->get_open_tag();
    }

    public function close_nav()
    {
        return $this->nav->get_close_tag();
    }

    public function open_nav_brand($attr = array())
    {
        $this->nav_brand->attr($attr); 
        $this->nav_brand->attr(array(
            "class" => "navbar-brand"
        ));
        return $this->nav_brand->get_open_tag();
    }

    public function close_nav_brand()
    {
        return $this->nav_brand->get_close_tag();
    }

    public function create_listmenu_button()
    {
        return "<span id=\"trigger-sidebar\" class=\"toolbar-trigger toolbar-icon-bg\">
                    <a data-toggle=\"tooltips\" data-placement=\"right\" title=\"Toggle Sidebar\">
                        <span class=\"icon-bg\">
                            <i class=\"ti ti-menu\"></i>
                        </span>
                    </a>
		        </span>";
    }

    public function open_nav_logo_area($attr = array())
    {
        $this->nav_logo_area->attr($attr); 
        $this->nav_logo_area->attr(array(
            "class" => "logo-area"
        ));
        return $this->nav_logo_area->get_open_tag();
    }

    public function close_nav_logo_area()
    {
        return $this->nav_logo_area->get_close_tag();
    }

    public function open_sidebar()
    {
        $str = $this->create_user_info();
        return "<div class=\"static-sidebar-wrapper sidebar-default\">
                <div class=\"static-sidebar\">
                <div class=\"sidebar\">
                $str ";

    }

    public function close_sidebar()
    {
        return "</div></div></div>";
    }

    public function open_content()
    {
        return "<div id=\"wrapper\">
        <div id=\"layout-static\">";
    }

    public function close_content()
    {
        return "</div></div>";
    }

    public function open_nav_toolbar()
    {
        return "<ul class=\"nav navbar-nav toolbar pull-right\">";
    }

    public function close_nav_toolbar()
    {
        // TODO: Implement close_nav_toolbar() method.
        return "</ul>";
    }

    public function create_nav_toolbar($icon = "", $action = "")
    {
        return "<li class=\"toolbar-icon-bg\" id=\"trigger-toolbar-search\">
                    <a href=\"$action\"><span class=\"icon-bg\"><i class=\"ti $icon\"></i></span></a>
                  </li>";
    }

    public function open_sidebar_menu()
    {
        return "<div class=\"widget stay-on-collapse\" id=\"widget-sidebar\">
                    <nav role=\"navigation\" class=\"widget-body\">
                        <ul class=\"acc-menu\">";
    }

    public function close_sidebar_menu()
    {
        return "</ul></nav></div>";
    }

    public function create_sidebar_menu($icon = "", $name = "",$action="")
    {
        return "<li><a href=\"$action\"><i class=\"$icon\"></i><span>$name</span></a></li>";
    }

    public function open_sidebar_submenu($icon = "", $name = "")
    {
        return "<li><a href=\"javascript:;\">
                    <i class=\"ti $icon\"></i><span>$name</span></a><ul class=\"acc-menu\">";
    }

    public function close_sidebar_submenu()
    {
        return "</ul></li>";
    }

    public function create_sidebar_submenu($name = "",$action="")
    {
        return "<li><a href='$action'>$name</a></li>";
    }

    public function open_container()
    {
        $str = $this->get_breadcrump();
        return "<div class=\"static-content-wrapper\">
                    <div class=\"static-content\">
                        <div class=\"page-content\">
                            $str
                            <div class=\"container-fluid\">";
    }

    public function close_container()
    {
        return "</div></div></div></div>";
    }

    public function create_nav_toolbar_submenu($name="",$action="")
    {
        //return "<li><a href=\"$action\"><i class=\"ti $icon\"></i><span>$name</span></a></li>";
    }

    public function open_nav_toolbar_with_submenu($icon = "", $title = "")
    {
        return "<li class=\"dropdown toolbar-icon-bg\">
                <a href=\"#\" class=\"dropdown-toggle username\" data-toggle=\"dropdown\">
                    <span class='icon-bg'><i class='ti $icon'></i></span>
                </a>
                <ul class=\"dropdown-menu userinfo arrow\">";
    }

    public function close_nav_toolbar_with_submenu()
    {
            return "</ul></li>";
    }

    public function create_nav_logo($img_url = "", $action = "#")
    {
        return "<a href=\"$action\">
                    <img style='height: 58px;' src=\"$img_url\" >
                </a>";
    }

    public function load_css($url="")
    {
        return "
              <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/fonts/themify-icons/themify-icons.css\" rel=\"stylesheet\">              <!-- Themify Icons -->
              <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/fonts/font-awesome/css/font-awesome.min.css\" rel=\"stylesheet\">        <!-- Font Awesome -->
              <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/css/styles.css\" rel=\"stylesheet\">                                     <!-- Core CSS with all styles -->
              <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/plugins/codeprettifier/prettify.css\" rel=\"stylesheet\">                <!-- Code Prettifier -->
              <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/plugins/iCheck/skins/minimal/blue.css\" rel=\"stylesheet\">              <!-- iCheck -->
              <link type=\"text/css\" href=\"$url"."template/template/v1.0.1/admin_html/assets/plugins/switchery/switchery.css\" rel=\"stylesheet\">        					<!-- Switchery -->
          ";
    }

    public function load_script($url="")
    {
        return "
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/js/jquery-1.10.2.min.js\"></script>
                <!-- Load jQuery -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/js/jqueryui-1.10.3.min.js\"></script>
                <!-- Load jQueryUI -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/js/bootstrap.min.js\"></script>
                <!-- Load Bootstrap -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/js/enquire.min.js\"></script>
                <!-- Load Enquire -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/velocityjs/velocity.min.js\"></script>
                <!-- Load Velocity for Animated Content -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/velocityjs/velocity.ui.min.js\"></script>

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/wijets/wijets.js\"></script>
                <!-- Wijet -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/codeprettifier/prettify.js\"></script>
                <!-- Code Prettifier  -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/bootstrap-switch/bootstrap-switch.js\"></script>
                <!-- Swith/Toggle Button -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/bootstrap-tabdrop/js/bootstrap-tabdrop.js\"></script>
                <!-- Bootstrap Tabdrop -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/iCheck/icheck.min.js\"></script>
                <!-- iCheck -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/nanoScroller/js/jquery.nanoscroller.min.js\"></script>
                <!-- nano scroller -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/js/application.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/demo/demo.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/demo/demo-switcher.js\"></script>

                <!-- End loading site level scripts -->

                <!-- Load page level scripts-->

                <!-- Charts -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/charts-flot/jquery.flot.min.js\"></script>
                <!-- Flot Main File -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/charts-flot/jquery.flot.pie.min.js\"></script>
                <!-- Flot Pie Chart Plugin -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/charts-flot/jquery.flot.stack.min.js\"></script>
                <!-- Flot Stacked Charts Plugin -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/charts-flot/jquery.flot.orderBars.min.js\"></script>
                <!-- Flot Ordered Bars Plugin-->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/charts-flot/jquery.flot.resize.min.js\"></script>
                <!-- Flot Responsive -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/charts-flot/jquery.flot.tooltip.min.js\"></script>
                <!-- Flot Tooltips -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/charts-flot/jquery.flot.spline.js\"></script>
                <!-- Flot Curved Lines -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/sparklines/jquery.sparklines.min.js\"></script>
                <!-- Sparkline -->

                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/switchery/switchery.js\"></script>
                <!-- Switchery -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/easypiechart/jquery.easypiechart.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/fullcalendar/moment.min.js\"></script>
                <!-- Moment.js Dependency -->
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/fullcalendar/fullcalendar.min.js\"></script>
                <!-- Calendar Plugin -->
                
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/datatables/jquery.dataTables.js\"></script>
                <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/plugins/datatables/dataTables.bootstrap.js\"></script>

                <!-- <script type=\"text/javascript\" src=\"$url"."/template/template/v1.0.1/admin_html/assets/demo/demo-index.js\"></script>
                Initialize scripts for this page-->

                <!-- End loading page level scripts-->
                ";
    }

    public function create_user_info()
    {
        if($this->userdata["display"] == true){
            $img = $this->userdata["img"];
            $username = $this->userdata["username"];
            $info = $this->userdata["info"];
            return "<div class=\"widget\">
                    <div class=\"widget-body\">
                        <div class=\"userinfo\">
                            <div class=\"avatar\">
                                <img src=\"$img\" class=\"img-responsive img-circle\">
                            </div>
                            <div class=\"info\">
                                <span class=\"username\">$username</span><br>
                                <span class=\"useremail\">$info</span>
                            </div>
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
        foreach($this->breadcrumb as $value){
            $str .= "<li><a href='".$value['action']."' >".$value['name']."</a></li>";
        }
        return "<ol class=\"breadcrumb\">$str</ol>";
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
        return new Panel_tools_temp2();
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
        return new DataTable_temp2();
    }

}

?>
