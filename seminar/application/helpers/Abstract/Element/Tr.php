<?php
require_once(__DIR__ . "/Element.php");

class Tr extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = "tr";
    }


}

?>
