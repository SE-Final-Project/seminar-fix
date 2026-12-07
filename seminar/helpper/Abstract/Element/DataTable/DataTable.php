<?php
require_once(__DIR__."/../Table.php");
abstract class DataTable {
    public $datatable;
    public $attr;
    abstract public function open();
    abstract public function close();
    abstract public function otherattribute($attr);
}
