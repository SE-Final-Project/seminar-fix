<?php
require_once(__DIR__ . "/Element.php");
class Row extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = "div";
    }
}