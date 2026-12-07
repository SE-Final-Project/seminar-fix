<?php
require_once(__DIR__ . "/Element.php");

class Label extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = 'label';
    }
}

?>