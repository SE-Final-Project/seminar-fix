<?php
require_once(__DIR__ . "/Element.php");

class Nav_Brand extends Element
{
    public function __construct()
    {
        parent::__construct();
        $this->name_tag = "a";
    }
}