<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(__DIR__."/Template/temp1.php");
require_once(__DIR__."/Template/temp2.php");
require_once(__DIR__."/Template/temp3.php");
require_once(__DIR__."/TemplateLayout/DandilionLayout01.php");
require_once(__DIR__."/TemplateLayout/AvenxoLayout01.php");
require_once(__DIR__."/TemplateLayout/WestiloLayout01.php");
if( !function_exists('template_helper') ) {

    function get_ui_management() {
        $ci = &get_instance();
        $ci->load->config("template_setting");
        $id = $ci->config->item("id");
        switch($id){
            case 1:
                return DandilionLayout01::get_instance();
            case 2:
                return AvenxoLayout01::get_instance();
            case 3:
                return WestiloLayout01::get_instance();
            default :
                return null;
        }

    }
    
    function get_ui_management_temp($iid) {
        $ci = &get_instance();
        $ci->load->config("template_setting");
        $id = $ci->config->item("id");
        $id=$iid;
        switch($id){
            case 1:
                return DandilionLayout01::get_instance();
            case 2:
                return AvenxoLayout01::get_instance();
            case 3:
                return WestiloLayout01::get_instance();
            default :
                return null;
        }

    }

}

?>