<?php
require_once(__DIR__."/DataTable.php");
class DataTable_temp2 extends DataTable {
    
    protected static $num_for_script = 0;
    
    function __construct() {
        $this->attr = array();
        $this->datatable = new Table();
        static::$num_for_script++;
        return $this;
    }
    
    public function close() {
        return $this->datatable->get_close_tag().
                '<script>$(document).ready(function() {
                    $("#dmtdatable'.static::$num_for_script.'").dataTable({
                        "language": {
                                "lengthMenu": "_MENU_"
                        }
                    });
                    $("#dmtdatable'.static::$num_for_script.' .dataTables_filter input").attr("placeholder","Search...");
                    //DOM Manipulation to move datatable elements integrate to panel
                        $("#dmtdatable'.static::$num_for_script.' .panel-ctrls").append($(".dataTables_filter").addClass("pull-right")).find("label").addClass("panel-ctrls-center");
                        $("#dmtdatable'.static::$num_for_script.' .panel-ctrls").append("<i class=\'separator\'></i>");
                        $("#dmtdatable'.static::$num_for_script.' .panel-ctrls").append($(".dataTables_length").addClass("pull-left")).find("label").addClass("panel-ctrls-center");

                        $("#dmtdatable'.static::$num_for_script.' .panel-footer").append($(".dataTable+.row"));
                        $("#dmtdatable'.static::$num_for_script.'_paginate .pagination").addClass("pull-right");
                });</script>';
    }

    public function open() {
        $this->datatable->attr($this->attr);
        $this->datatable->attr(array(
            "id" => "dmtdatable".static::$num_for_script,
            "class" => "table table-striped table-bordered",
            "cellspacing"=>"0",
            "width"=>"100%"
        ));
        return $this->datatable->get_open_tag();
    }

    public function otherattribute($attr) {
        $this->attr = $attr;
        return $this;
    }

}