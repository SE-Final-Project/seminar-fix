<?php
require_once(__DIR__ . "/Element.php");

class Panel_Content extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = 'div';
    }
}

?>