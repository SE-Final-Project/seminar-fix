<?php
require_once(__DIR__ . "/Element.php");

class Nav_Logo_Area extends Element
{
    public function __construct()
    {
        parent::__construct();
        $this->name_tag = "div";
    }
}