<?php
require_once(__DIR__ . "/Element.php");

class Form extends Element
{
    function __construct()
    {
        parent::__construct();
        $this->name_tag = 'form';
    }
}

?>
