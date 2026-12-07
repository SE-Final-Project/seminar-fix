<?php
require_once(__DIR__ . "/Element.php");

class Panel_Head extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = 'div';
    }
}

?>