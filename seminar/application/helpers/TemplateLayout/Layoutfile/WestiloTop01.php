<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <?php echo $this->load_css($this->data()->base_url); ?>
    <?php echo $this->load_script($this->data()->base_url); ?>
    <title><?php echo $this->data()->title; ?></title>
</head>
<body class="leftbar-view">
<!--Topbar Start Here-->
<header class="topbar clearfix" <?php echo $this->data()->navigator->get_style(); ?> >
    <!--Topbar Left Branding With Logo Start-->
    <div class="topbar-left pull-left">
        <div class="clearfix">
            <ul class="left-branding pull-left clickablemenu ttmenu dark-style menu-color-gradient">
                <li><span class="left-toggle-switch"><i class="zmdi zmdi-menu"></i></span></li>
                <li>
                    <div style="padding-top: 6%;" class="logo">
                        <!--<a  href="index.html" title="Admin Template"><img src="<?php echo $this->data()->logo_path; ?>" alt="logo"></a>-->
                    </div>
                </li>
            </ul>
            <!--Mobile Search and Rightbar Toggle-->
            <ul class="branding-right pull-right">
                <li><a href="#" class="btn-mobile-search btn-top-search"><i class="zmdi zmdi-search"></i></a></li>
                <li><a href="#" class="btn-mobile-bar"><i class="zmdi zmdi-menu"></i></a></li>
            </ul>
        </div>
    </div>
    <!--Topbar Left Branding With Logo End-->
    <!--Topbar Right Start-->
    <div class="topbar-right pull-right">
        <div class="clearfix">
            <ul class="pull-right top-right-icons">
                <?php
                    foreach($this->data()->top_menu as $topmenu){
                ?>
                <li class="dropdown apps-dropdown">
                    <a href="<?php echo $topmenu->href; ?>" class="btn-apps dropdown-toggle" <?php if(count($topmenu->group_menu) != 0){ ?>data-toggle="dropdown" <?php } ?>>
                        <?php echo $topmenu->icon; ?>
                    </a>
                    <?php if(count($topmenu->group_menu) != 0){ ?>
                        <div class="dropdown-menu">
                            <ul class="more-apps">
                                <?php 
                                    foreach($topmenu->group_menu as $groupmenu){ 
                                        foreach($groupmenu->menu as $menu){ 
                                    ?>
                                        <li>
                                            <a href="<?php echo $menu->href; ?>">
                                                <?php echo $menu->icon.$menu->name; ?>
                                            </a>
                                        </li>
                                    <?php } ?>
                                <?php 
                                    } 
                                ?>
                            </ul>
                        </div>
                    <?php } ?>
                </li>
                <?php
                    }
                ?>
            </ul>
        </div>
    </div>
    <!--Topbar Right End-->
</header>
<!--Topbar End Here-->
<!--Leftbar Start Here-->
<aside class="leftbar">
    <div class="left-aside-container">
        <div class="user-profile-container">
            <div class="user-profile clearfix">
                <div class="admin-user-thumb">
                    <img src="<?php echo $this->data()->userinfo->picture; ?>" alt="admin">
                </div>
                <div class="admin-user-info">
                    <ul>
                        <li><a href="#"><?php echo $this->data()->userinfo->firstname." ".$this->data()->userinfo->lastname; ?></a></li>
                        <li><a href="#"><?php echo $this->data()->userinfo->detail; ?></a></li>
                    </ul>
                </div>
            </div>
            <div class="admin-bar">
                <ul>
                    <?php
                        $i = 0;
                        foreach($this->data()->system_menu as $group_menu){
                            if($i != 0){
                             ?>
                             <?php
                            }
                            foreach($group_menu->menu as $menu){
                    ?>
                                <li>
                                    <a href="<?php echo $menu->href; ?>"><?php echo $menu->icon; ?></i></a>
                                </li>
                    <?php
                            }
                        }
                    ?>
                </ul>
            </div>
        </div>
        <ul class="list-accordion tree-style">
            
            <?php
                foreach($this->data()->main_menu as $group_menu){
                    ?>
                    <li class="list-title"><?php echo $group_menu->name; ?></li>
                    <?php
                    foreach($group_menu->menu as $menu){
                    ?>
                    
                    <li>
                        <a href="<?php echo $menu->href; ?>"><?php echo $menu->icon; ?><span class="list-label"><?php echo $menu->name; ?></span></a>
                        <?php
                        if(count($menu->menu) != 0){
                        ?>
                            <ul>
                            <?php
                                foreach($menu->menu as $submenu){
                            ?>
                                    <li><a href="<?php echo $submenu->href; ?>"><?php echo $submenu->name; ?></a></li>
                            <?php
                                }
                            ?>    
                            </ul>
                        <?php
                            }
                        ?>   
                    </li>
            <?php
                    }
                }
            ?>
        </ul>
    </div>
</aside>
<!--Leftbar End Here-->
<!--Page Container Start Here-->
<section class="main-container">
    <div class="container-fluid">
        <div class="page-header filled full-block light">
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <h2><?php echo $this->data()->title; ?></h2>
                    <p></p>
                </div>
                <div class="col-md-6 col-sm-6">
                    <ul class="list-page-breadcrumb">
                        <?php 
                            $i=0;
                            $length = count($this->data()->breadcrumb)-1;
                            foreach($this->data()->breadcrumb as $breadcrumb){ 
                                if($i != $length){
                        ?>
                                    <li <?php echo $i==$length?"class='active-page'":""; ?> >
                                        <a href="<?php echo $breadcrumb->href; ?>"><?php echo $breadcrumb->name; ?><i class="zmdi zmdi-chevron-right"></i></a>
                                    </li>
                            <?php 
                                }else{
                                    ?>
                                    <li <?php echo $i==$length?"class='active-page'":""; ?> >
                                        <a href="<?php echo $breadcrumb->href; ?>"><?php echo $breadcrumb->name; ?></a>
                                    </li>
                                    <?php
                                }
                                $i++;
                            } 
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>