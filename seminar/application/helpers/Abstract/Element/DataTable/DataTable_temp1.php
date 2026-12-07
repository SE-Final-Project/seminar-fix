<?php
require_once(__DIR__."/DataTable.php");
class DataTable_temp1 extends DataTable {
    
    protected static $num_for_script = 0;
    
    function __construct() {
        $this->attr = array();
        $this->datatable = new Table();
        static::$num_for_script++;
        return $this;
    }

    
    public function close() {
        return $this->datatable->get_close_tag()."<script>"
                . '(function($) {
                    $(document).ready(function(e) {
                        $("table#dmtdatatable'.static::$num_for_script.'").dataTable({sPaginationType: "full_numbers"});
                    });
                }) (jQuery);</script>';
    }

    public function open() {
        $this->datatable->attr($this->attr);
        $this->datatable->attr(array(
            "id" => "dmtdatatable".static::$num_for_script,
            "class"=>"da-table"
        ));
        return $this->datatable->get_open_tag();
    }

    public function otherattribute($attr) {
        $this->attr = $attr;
        return $this;
    }

}
