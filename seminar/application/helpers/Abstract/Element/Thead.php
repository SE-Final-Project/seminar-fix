<?php
require_once(__DIR__ . "/Element.php");

class Thead extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = "thead";
    }


}

?>
