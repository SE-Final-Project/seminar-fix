<?php
require_once(__DIR__ . "/Element.php");

class Table extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = "table";
    }


}

?>
