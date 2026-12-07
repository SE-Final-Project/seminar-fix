<?php
require_once(__DIR__."/Panel_option.php");
class Panel_tools_temp3 implements Panel_option {
    public $collapse = "";
    
    public function collapse() {
        $this->collapse = '<li class="widget-toggle"  ><a href="#"><i class="zmdi zmdi-chevron-down" style="margin: 30%;" ></i></a></li>';
        return $this;
    }

    public function __toString() {
        return '<div class="pull-right w-action">
                                <ul class="widget-action-bar">
                                    <li class="dropdown">
                                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                        <i class="zmdi zmdi-more" style="padding: 25%;" ></i></a>
                                        <ul class="dropdown-menu">'.
                                        $this->collapse
                                        .'
                                        </ul>
                                    </li>
                                </ul>
                            </div>';
    }

}
