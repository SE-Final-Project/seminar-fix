<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <!-- Viewport metatags -->
    <meta name="HandheldFriendly" content="true" />
    <meta name="MobileOptimized" content="320" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <!-- iOS webapp metatags -->
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black" />

    <?php echo $this->load_css($this->data()->base_url); ?>
    <?php echo $this->load_script($this->data()->base_url); ?>
    <title><?php echo $this->data()->title; ?></title>

</head>

<body>
    <!-- Main Wrapper. Set this to 'fixed' for fixed layout and 'fluid' for fluid layout' -->
    <div id="da-wrapper" class="fluid">

        <!-- Header -->
        <div id="da-header">

            <div id="da-header-top" <?php echo $this->data()->navigator->get_style(); ?> >

                <!-- Container -->
                <div class="da-container clearfix">

                    <!-- Logo Container. All images put here will be vertically centere -->
                    <div id="da-logo-wrap">
                        <div id="da-logo">
                            <div id="da-logo-img">
                                <a href="dashboard.html">
                                    <img src="<?php echo $this->data()->logo_path; ?>" alt="" />
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Header Toolbar Menu -->
                    <div id="da-header-toolbar" class="clearfix">
                        <div id="da-user-profile">
                            <div id="da-user-avatar">
                                <img src="<?php echo $this->data()->userinfo->picture; ?>" alt="" />
                            </div>
                            <div id="da-user-info">
                                <?php echo $this->data()->userinfo->firstname." ".$this->data()->userinfo->lastname; ?>
                                <span class="da-user-title"><?php echo $this->data()->userinfo->detail; ?></span>
                            </div>
                            <ul class="da-header-dropdown">
                                <li class="da-dropdown-caret">
                                    <span class="caret-outer"></span>
                                    <span class="caret-inner"></span>
                                </li>
                                <?php
                                    $i = 0;
                                    foreach($this->data()->system_menu as $group_menu){
                                        if($i != 0){
                                        ?>
                                           <li class="da-dropdown-divider"></li>
                                        <?php
                                        }
                                        foreach($group_menu->menu as $menu){
                                ?>
                                             <li><a href="<?php echo $menu->href; ?>"><?php echo $menu->name; ?></a></li>
                                <?php
                                        }
                                        $i++;
                                    }
                                ?>
                            </ul>
                        </div>
                        <div id="da-header-button-container">
                            <ul>
                                <?php foreach ($this->data()->top_menu as $topmenu){
                                ?>
                                    <li class="da-header-button">
                                            <div style="margin: 30%;">
                                                <a style="color: white;" href="<?php echo $topmenu->href; ?>">
                                                <?php echo $topmenu->icon; ?>
                                                </a>
                                            </div>                                        
                                            <?php
                                                if(count($topmenu->group_menu) != 0){
                                                    ?>
                                                    <ul class="da-header-dropdown">
                                                    <?php
                                                    $i = 0;
                                                    foreach($topmenu->group_menu as $groupmenu){
                                                        if($i != 0){
                                                        ?>
                                                         <li class="da-dropdown-divider"></li>
                                                        <?php
                                                        }
                                                        foreach($groupmenu->menu as $menu){
                                                      ?>
                                                        <li>
                                                            <a href="<?php echo $menu->href; ?>">
                                                                <?php echo $menu->name; ?>
                                                            </a>
                                                        </li>
                                                     <?php
                                                        }
                                                        $i++;
                                                    }
                                                    ?>
                                                    </ul>
                                                    <?php
                                                }
                                            ?>
                                    </li>
                                    
                                <?php
                                } ?>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

            <div id="da-header-bottom">
                <!-- Container -->
                <div class="da-container clearfix">

<!--                    <div id="da-search">
                        <form>
                            <input type="text" placeholder="Search..." />
                        </form>
                    </div>-->

                    <!-- Breadcrumbs -->
                    <div id="da-breadcrumb">
                        <ul>
                            <?php 
                                $i=0;
                                $length = count($this->data()->breadcrumb)-1;
                                foreach($this->data()->breadcrumb as $breadcrumb){ 
                            ?>
                                <li <?php echo $i==$length?"class='active'":""; ?> >
                                    <a href="<?php echo $breadcrumb->href; ?>"><?php echo $breadcrumb->name; ?></a>
                                </li>
                            <?php 
                                    $i++;
                                } 
                            ?>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <!-- Content -->
        <div id="da-content">

            <!-- Container -->
            <div class="da-container clearfix">

                <!-- Sidebar Separator do not remove -->
                <div id="da-sidebar-separator"></div>

                <!-- Sidebar -->
                <div id="da-sidebar">

                    <!-- Main Navigation -->
                    <div id="da-main-nav" class="da-button-container">
                        <ul>
                            <?php
                                foreach($this->data()->main_menu as $group_menu){
                                    foreach($group_menu->menu as $menu){
                            ?>
                                    <li class="">
                                        <a href="<?php echo $menu->href; ?>">
                                            <!-- Icon Container -->
                                            <span class="da-nav-icon" style="padding: 5%;">
                                                <?php echo $menu->icon; ?>
                                            </span> <?php echo $menu->name; ?>
                                        </a>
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

                </div>

                <!-- Main Content Wrapper -->
                <div id="da-content-wrap" class="clearfix">

                    <!-- Content Area -->
                    <div id="da-content-area">
                        
                    
