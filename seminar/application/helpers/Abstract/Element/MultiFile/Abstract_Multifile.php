<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Abstruct_Multifile
 *
 * @author Pakkaphon
 */
abstract class Abstruct_Multifile {
    abstract public function otherattribute($attr=array());
    abstract public function maxlength($i=0);
    abstract public function accept($str="");
    abstract public function maxsize($byte = 0);
    abstract public function sumsize($byte = 0);
    abstract public function set_preview($enable=true);
}
