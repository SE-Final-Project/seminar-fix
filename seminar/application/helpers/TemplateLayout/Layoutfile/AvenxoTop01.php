<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $this->data()->title; ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="description" content="Avenxo Admin Theme">
    <meta name="author" content="KaijuThemes">

    <?php echo $this->load_css($this->data()->base_url); ?>
    <?php echo $this->load_script($this->data()->base_url); ?>

</head>

<body class="animated-content">
    <!-- <body> -->

    <header id="topnav" class="navbar navbar-default navbar-fixed-top" role="banner" <?php echo $this->data()->navigator->get_style(); ?> >

        <div class="logo-area">
            <span id="trigger-sidebar" class="toolbar-trigger toolbar-icon-bg" >
			<a data-toggle="tooltips" data-placement="right" title="Toggle Sidebar">
				<span class="icon-bg">
					<i class="ti ti-menu"></i>
				</span>
            </a>
            </span>

            <a class="" style="padding-top: 2%;" href=""><img src="<?php echo $this->data()->logo_path; ?>" alt="" /></a>
        </div>
        <!-- logo-area -->

        <ul class="nav navbar-nav toolbar pull-right">
            <?php
                foreach($this->data()->top_menu as $topmenu){
            ?>
            <li class="dropdown toolbar-icon-bg">
                <a href="<?php echo $topmenu->href; ?>" class="dropdown-toggle" <?php if(count($topmenu->group_menu) != 0){?>data-toggle='dropdown'<?php } ?>>
                    <span class="icon-bg"><?php echo $topmenu->icon; ?></span>
                </a>
                <?php
                    if(count($topmenu->group_menu) != 0){
                        ?>
                        <ul class="dropdown-menu userinfo arrow">
                        <?php
                        $i=0;
                        foreach($topmenu->group_menu as $groupmenu){
                            if($i != 0){
                             ?>
                                <li class="divider"></li>
                             <?php
                            }
                            foreach ($groupmenu->menu as $menu){
                ?>
                
                         <li><a href="<?php echo $menu->href; ?>"><?php echo $menu->icon.$menu->name; ?></a></li>
                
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
                }
            ?>
            <li class="dropdown toolbar-icon-bg">
                <a href="#" class="dropdown-toggle username" data-toggle="dropdown">
                    <img class="img-circle" src="<?php echo $this->data()->userinfo->picture; ?>" alt="" />
                </a>
                <ul class="dropdown-menu userinfo arrow">
                    <?php
                        $i = 0;
                        foreach($this->data()->system_menu as $group_menu){
                            if($i != 0){
                             ?>
                                <li class="divider"></li>
                             <?php
                            }
                            foreach($group_menu->menu as $menu){
                    ?>
                                 <li><a href="<?php echo $menu->href; ?>"><?php echo $menu->icon.$menu->name; ?></a></li>
                    <?php
                            }
                            $i++;
                        }
                    ?>
                </ul>
            </li>

        </ul>

    </header>

    <div id="wrapper">
        <div id="layout-static">
            <div class="static-sidebar-wrapper sidebar-default">
                <div class="static-sidebar">
                    <div class="sidebar">
                        <div class="widget">
                            <div class="widget-body">
                                <div class="userinfo">
                                    <div class="avatar">
                                        <img src="<?php echo $this->data()->userinfo->picture; ?>" class="img-responsive img-circle">
                                    </div>
                                    <div class="info">
                                        <span class="username"><?php echo $this->data()->userinfo->firstname." ".$this->data()->userinfo->lastname; ?></span><br>
                                        <span class="useremail"><?php echo $this->data()->userinfo->detail; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="widget stay-on-collapse" id="widget-sidebar">
                            <nav role="navigation" class="widget-body">
                                <ul class="acc-menu">
                                    
                                    <?php
                                        foreach($this->data()->main_menu as $group_menu){
                                            ?>
                                            <li class="nav-separator"><span><?php echo $group_menu->name; ?></span></li>
                                            <?php
                                            foreach($group_menu->menu as $menu){
                                    ?>
                                            <li class="">
                                                <a href="<?php echo $menu->href; ?>">
                                                    <?php echo $menu->icon.$menu->name; ?>
                                                </a>
                                                <?php
                                                if(count($menu->menu) != 0){
                                                ?>
                                                    <ul class="acc-menu">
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
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="static-content-wrapper">
                <div class="static-content">
                    <div class="page-content">
                        <ol class="breadcrumb">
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
                        </ol>
                        <div class="container-fluid">
                            
          