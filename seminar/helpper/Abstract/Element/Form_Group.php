<?php
require_once(__DIR__ . "/Element.php");

class Form_Group extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = 'div';
    }
}

?>
