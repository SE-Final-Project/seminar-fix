<?php
require_once(__DIR__ . "/Element.php");
class Textarea extends Element {
    function __construct()
    {
        parent::__construct();
        $this->name_tag = 'textarea';
    }
}
