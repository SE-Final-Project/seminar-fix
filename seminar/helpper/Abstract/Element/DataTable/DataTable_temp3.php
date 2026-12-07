<?php
require_once(__DIR__."/DataTable.php");
class DataTable_temp3 extends DataTable {
    
    function __construct() {
        $this->attr = array();
        $this->datatable = new Table();
        return $this;
    }
    
    public function close() {
        return $this->datatable->get_close_tag();
    }

    public function open() {
        $this->datatable->attr($this->attr);
        $this->datatable->attr(array(
            "class" => "table data-tbl"
        ));
        return $this->datatable->get_open_tag();
    }

    public function otherattribute($attr) {
        $this->attr = $attr;
        return $this;
    }

}