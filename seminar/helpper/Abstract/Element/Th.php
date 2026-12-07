<?php
require_once(__DIR__ . "/Element.php");

class Th extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = "th";
    }


}

?>
