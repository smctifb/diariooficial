<?php

/**
 * Classe para controle e geração do MENU do CMS
 * 
 * @author Cledson Lodi <cledson@imaxis.com.br>
 */
class CMSMenu {

    private $areas;
    private $currentTab;
    private $currentName;
    private $currentDescription;
    private $currentActions;
    private $local;
    private $displaySystemMenu = false;
    private $displayNotificationMenu = false;
    private $permissionCtrl;


    /**
     * Construtor padrão
     *
     * @param string $local
     */
    public function __construct($local = null) {
        $this->areas = Spyc::YAMLLoad(CONFIGPATH . 'configMenu.yaml');
        $this->local = $local;
        $this->displaySystemMenu = false;
        $this->displayNotificationMenu = false;
        $this->permissionCtrl = new PermissionCtrl();
    }
    


    /**
     * Método que retorna a ABA atual de acesso
     * 
     * @return string
     */
    public function getCurrentTab() {
        return $this->currentTab;
    }



    /**
     * Método para retorno do nome da área atual
     * 
     * @return string
     */
    public function getCurrentName() {
        return $this->currentName;
    }



    /**
     * Método para retorno da Descrição da Aba atual
     * 
     * @return string
     */
    public function getCurrentDescription() {
        return $this->currentDescription;
    }
    


    /**
     * Método que retorna as ações que podem ser implementadas na área atual
     * 
     * @return string
     */
    public function getActions() {
        return $this->currentActions;
    }
    


    /**
     * Método para retorno de todos os setores do sistema
     * 
     * @return Object
     */
    function getAreas() {
        return $this->areas;
    }
    


    /**
     * Retorna as TABS do Menu (VERSÃO mobile)
     * gerado automaticamente conforme as permissões do sistema
     * 
     * @return string
     */
    function getHtmlDesktopMenu() {
        $html = '';
        $html.= '<ul class="header-tabs nav align-self-end font-size-lg" role="tablist">';
            $report = false;
            foreach ($this->areas as $areas) { 
                $i = 0;
                foreach ($areas as $tab => $links) {
                    if ($tab == 'Sistema') {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            $this->displaySystemMenu = true;
                        }
                    } else if ($tab == 'Notifications') {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {

                            $this->displayNotificationMenu = true;
                        }
                    } else {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            if($this->isDisplayedItemMenu($links)) {
                                $html.= '<li class="nav-item">';
                                $html.= '<a href="#" class="nav-link py-4 px-4 '.($i == 0 ? 'active' : '').' item-'.removeSeparators(removeAccents($tab)).'" data-toggle="tab" data-target="#'.removeSeparators(removeAccents($tab)).'" role="tab">';
                                    $html.= '<i class="fad '.$links['icon'].' text-white mr-2"></i>';
                                    $html.= '<span class="menu-text">'.$tab.'</span>';
                                $html.= '</a>';
                                $html.= '</li>';
                                $i++;
                            }
                        }
                    }
                    if (!$report) {
                        $report = $this->permissionCtrl->getPermissionAreas($links['subItens'], true);
                    }
                }
            }
            if ($report) {
                $html.= '<li class="nav-item">';
                    $html.= '<a href="#" class="nav-link py-4 px-3 item-Report" data-toggle="tab" data-target="#Report" role="tab">';
                        $html.= '<i class="fad fa-file-invoice text-white mr-2"></i>';
                        $html.= '<span class="menu-text">Relatórios</span>';
                    $html.= '</a>';
                $html.= '</li>';
            }
        $html.= '</ul>';
        return $html;
    }



    /**
     * Retorna o HTML do Menu
     * gerado automaticamente conforme as permissões do sistema
     * 
     * @return string
     */
    function getHtmlMenu2() {
        $html = '';
        $html.= '<div class="header-navs header-navs-left" id="kt_header_navs">';
            $html.= '<ul class="header-tabs p-5 p-lg-0 d-flex d-lg-none nav nav-bold nav-tabs" role="tablist" kt-hidden-height="68">';
            $report = false;
            foreach ($this->areas as $areas) {
                $i = 0;
                foreach ($areas as $tab => $links) {
                    if ($tab == 'Sistema') {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            $this->displaySystemMenu = true;
                        }
                    } else if ($tab == 'Notifications') {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            $this->displayNotificationMenu = true;
                        }
                    } else {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            $html.= '<li class="nav-item mr-2">';
                                $html.= '<a href="#" class="nav-link btn btn-clean '.($i == 0 ? 'active' : '').' item-'.removeSeparators(removeAccents($tab)).'" data-toggle="tab" data-target="#'.removeSeparators(removeAccents($tab)).'" role="tab">';
                                    $html.= '<i class="fad '.$links['icon'].' text-white"></i>';
                                    $html.= '&nbsp;'.$tab;
                                $html.= '</a>';
                            $html.= '</li>';
                            $i++;
                        }
                    }
                    if (!$report) {
                        $report = $this->permissionCtrl->getPermissionAreas($links['subItens'], true);
                    }
                }
            }
            if ($report) {
                $html.= '<li class="nav-item mr-2">';
                    $html.= '<a href="#" class="nav-link btn btn-clean item-Report" data-toggle="tab" data-target="#Report" role="tab">';
                        $html.= '<i class="fad flaticon-doc text-white"></i>';
                        $html.= '&nbsp;Relatórios';
                    $html.= '</a>';
                $html.= '</li>';
            }
            $html.= '</ul>';

            $html.= '<div class="tab-content">';
                foreach ($this->areas as $areas) {
                    $i = 0;
                    foreach ($areas as $tab => $links) {
                        if ($tab != 'Sistema' && $tab != 'Site') {
                            $active = false;
                            if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                                $html.= '<div class="tab-pane py-5 p-lg-0 show '.($i == 0 ? 'active' : '').' " id="'.removeSeparators(removeAccents($tab)).'">';
                                    $html.= '<div class="header-menu header-menu-mobile header-menu-layout-default">';
                                        $html.= '<ul class="menu-nav">';
                                            $html.= '<li class="menu-item menu-item-active">';
                                                $html.= '<a href="'. base_url('admin/Init').'" class="btn btn-light-primary font-weight-bold my-2 my-lg-0">';
                                                    $html.= '<i class="mr-1 fad fa-home"></i>';
                                                    $html.= '<span class="menu-text">Home</span>';
                                                $html.= '</a>';
                                            $html.= '</li>';
                                            foreach ($links['subItens'] as $subMenu => $value) {
                                                if ($value['mode'] != 'Report') {
                                                    if ($subMenu == $this->local) {
                                                        $active = true;
                                                        $this->currentTab = $tab;
                                                        $this->currentName = $value['name'];
                                                        $this->currentDescription = $value['description'];
                                                        $this->currentActions = $value['actions'];
                                                    }
                                                    if ($this->isDisplayedItemMenu($value)) {
                                                        if($this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_CONSULT) || 
                                                           $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_INSERT) || 
                                                           $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_UPDATE)) {
                                                            $html.= '<li class="menu-item '.($subMenu == $this->local ? 'menu-item-active' : '').'">';
                                                                $html.= '<a href="'.base_url('admin/'.$subMenu.'/'.$value['mode']).'" alt="'.$value['description'].'" title="'.$value['description'].'" class="menu-link menu-click">';
                                                                    $html.= '<i class="mr-1 '.$value['icon'].'"></i>';
                                                                    $html.= '<span class="menu-text">';
                                                                        $html.= $value['name'];
                                                                    $html.= '</span>';
                                                                $html.= '</a>';
                                                            $html.= '</li>';
                                                        }
                                                    }
                                                }
                                            }
                                        $html.= '</ul>';
                                    $html.= '</div>';
                                $html.= '</div>';
                                $i++;
                            }
                            if($active) {
                                $html.='<script>';
                                    $html.='$(".nav-link").removeClass("active");';
                                    $html.='$(".tab-pane").removeClass("active");';
                                    $html.='$(".item-'.removeSeparators(removeAccents($tab)).'").addClass("active");';
                                    $html.='$("#'.removeSeparators(removeAccents($tab)).'").addClass("active");';
                                $html.='</script>';
                            }
                        }
                    }
                }                
                if ($report) {
                    $active = false;
                    $html.= '<div class="tab-pane py-5 p-lg-0 show" id="Report">';
                        $html.= '<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">';
                            $html.= '<ul class="menu-nav">';
                                $html.= '<li class="menu-item menu-item-active">';
                                    $html.= '<a href="'. base_url('admin/Init').'" class="btn btn-light-primary font-weight-bold my-2 my-lg-0">';
                                        $html.= '<i class="mr-1 fad fa-home"></i>';
                                        $html.= '<span class="menu-text">Início</span>';
                                    $html.= '</a>';
                                $html.= '</li>';
                                foreach ($this->areas as $areas) {
                                    $menu = false;
                                    $itemHtmlMenu = '';
                                    $itemTitleMenu = '';
                                    foreach ($areas as $tab => $links) {
                                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], true)) {
                                            $menu = true;
                                            foreach ($links['subItens'] as $subMenu => $value) {
                                                if ($value['mode'] == 'Report') {
                                                    if ($subMenu == $this->local) {
                                                        $active = true;
                                                        $this->currentTab = $tab;
                                                        $this->currentName = $value['name'];
                                                        $this->currentDescription = $value['description'];
                                                        $this->currentActions = $value['actions'];
                                                    }
                                                    if ($this->isDisplayedItemMenu($value)) {
                                                        if($this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_GENERATE)) {
                                                            $itemHtmlMenu.= '<li class="menu-item" aria-haspopup="true">';
                                                                $itemHtmlMenu.= '<a href="'.base_url('admin/'.$subMenu.'/'.$value['mode']).'" alt="'.$value['name'].'" title="'.$value['name'].'" class="menu-link">';
                                                                    $itemHtmlMenu.= '<i class="fad '.$value['icon'].'"></i>';
                                                                    $itemHtmlMenu.= '<span class="menu-text">&nbsp;'.$value['name'].'</span>';
                                                                $itemHtmlMenu.= '</a>';
                                                            $itemHtmlMenu.= '</li>';
                                                            $itemTitleMenu = $tab;
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                        if ($menu && !empty($itemHtmlMenu)) {
                                            $html.= '<li class="menu-item menu-item-submenu menu-item-rel" data-menu-toggle="click" aria-haspopup="true">';
                                                $html.= '<a href="javascript:;" class="menu-link menu-toggle">';
                                                    $html.= '<span class="menu-text">'.$itemTitleMenu.'</span>';
                                                    $html.= '<span class="menu-desc"></span>';
                                                    $html.= '<i class="menu-arrow"></i>';
                                                $html.= '</a>';
                                                $html.= '<div class="menu-submenu menu-submenu-classic menu-submenu-left min-w-295px">';
                                                    $html.= '<ul class="menu-subnav">';
                                                        $html.= $itemHtmlMenu;
                                                    $html.= '</ul>';
                                                $html.= '</div>  ';
                                            $html.= '</li>';
                                            $itemHtmlMenu = "";
                                        }
                                    }
                                }
                            $html.= '</ul>';
                        $html.= '</div>';
                    $html.= '</div>';
                    if($active) {
                        $html.='<script>';
                            $html.='$(".nav-link").removeClass("active");';
                            $html.='$(".tab-pane").removeClass("active");';
                            $html.='$(".item-Report").addClass("active");';
                            $html.='$("#Report").addClass("active");';
                        $html.='</script>';
                    }
                }
                $html.= '<style>.active .text-white{color:#181c32 !important}</style>';
            $html.= '</div>';
        $html.= '</div>';
        return $html;
    }

    /**
     * Retorna o HTML dos agrupamentos de menus (se existirem)
     * 
     * @return string
     */
    function getHtmlMenu(){
        $report = false;
        $html = '';
        $html.= '<div class="header-navs header-navs-left" id="kt_header_navs">';

            //Monta estrutura do menu mobile e verifica permissões
            $html.= '<ul class="header-tabs p-5 p-lg-0 d-flex d-lg-none nav nav-bold nav-tabs" role="tablist" kt-hidden-height="68">';
            foreach ($this->areas as $areas) {
                $i = 0;
                foreach ($areas as $tab => $links) {
                    if ($tab == 'Sistema') {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            $this->displaySystemMenu = true;
                        }
                    } else if ($tab == 'Notifications') {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            $this->displayNotificationMenu = true;
                        }
                    } else {
                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                            $html.= '<li class="nav-item mr-2">';
                                $html.= '<a href="#" class="nav-link btn btn-clean '.($i == 0 ? 'active' : '').' item-'.removeSeparators(removeAccents($tab)).'" data-toggle="tab" data-target="#'.removeSeparators(removeAccents($tab)).'" role="tab">';
                                    $html.= '<i class="fad '.$links['icon'].' text-white"></i>';
                                    $html.= '&nbsp;'.$tab;
                                $html.= '</a>';
                            $html.= '</li>';
                            $i++;
                        }
                    }
                    if (!$report) {
                        $report = $this->permissionCtrl->getPermissionAreas($links['subItens'], true);
                    }
                }
            }
            if ($report) {
                $html.= '<li class="nav-item mr-2">';
                    $html.= '<a href="#" class="nav-link btn btn-clean item-Report" data-toggle="tab" data-target="#Report" role="tab">';
                        $html.= '<i class="fad flaticon-doc text-white"></i>';
                        $html.= '&nbsp;Relatórios';
                    $html.= '</a>';
                $html.= '</li>';
            }
            $html.= '</ul>';
            //end monta estrutura do menu mobile e verifica permissões

            $html.= '<div class="tab-content">';
                foreach ($this->areas as $areas) {
                    $i = 0;

                    foreach ($areas as $tab => $links) {
                        if ($tab != 'Sistema' && $tab != 'Site') {
                            $active = false;
                            if($this->permissionCtrl->getPermissionAreas($links['subItens'], false)) {
                                $html.= '<div class="tab-pane py-5 p-lg-0 show '.($i == 0 ? 'active' : '').' " id="'.removeSeparators(removeAccents($tab)).'">';
                                    $html.= '<div class="header-menu header-menu-mobile header-menu-layout-default">';
                                        $html.= '<ul class="menu-nav">';
                                            $html.= '<li class="menu-item menu-item-active">';
                                                $html.= '<a href="'. base_url('admin/Init').'" class="btn btn-light-primary font-weight-bold my-2 my-lg-0">';
                                                    $html.= '<i class="mr-1 fad fa-home"></i>';
                                                    $html.= '<span class="menu-text">início</span>';
                                                $html.= '</a>';
                                            $html.= '</li>';
                                            foreach ($links['subItens'] as $subMenu => $value) {
                                                if ($value['mode'] != 'Report') {
                                                    if ($subMenu == $this->local) {
                                                        $active = true;
                                                        $this->currentTab = $tab;
                                                        $this->currentName = $value['name'];
                                                        $this->currentDescription = $value['description'];
                                                        $this->currentActions = $value['actions'];
                                                    }
                                                    if ($this->isDisplayedItemMenu($value)) {
                                                        if($this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_CONSULT) || 
                                                           $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_INSERT) || 
                                                           $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_UPDATE)) {
                                                            $html.= '<li class="menu-item '.($subMenu == $this->local ? 'menu-item-active' : '').'">';
                                                                $html.= '<a href="'.base_url('admin/'.$subMenu.'/'.$value['mode']).'" alt="'.$value['description'].'" title="'.$value['description'].'" class="menu-link menu-click">';
                                                                    $html.= '<i class="mr-1 '.$value['icon'].'"></i>';
                                                                    $html.= '<span class="menu-text">';
                                                                        $html.= $value['name'];
                                                                    $html.= '</span>';
                                                                $html.= '</a>';
                                                            $html.= '</li>';
                                                        }
                                                    }
                                                }
                                            }
                                        $html.= '</ul>';
                                    $html.= '</div>';
                                $html.= '</div>';
                                $i++;
                            }
                            if($active) {
                                $html.='<script>';
                                    $html.='$(".nav-link").removeClass("active");';
                                    $html.='$(".tab-pane").removeClass("active");';
                                    $html.='$(".item-'.removeSeparators(removeAccents($tab)).'").addClass("active");';
                                    $html.='$("#'.removeSeparators(removeAccents($tab)).'").addClass("active");';
                                $html.='</script>';
                            }
                        }
                    } 
                }                
                if ($report) {
                    $active = false;
                    $html.= '<div class="tab-pane py-5 p-lg-0 show" id="Report">';
                        $html.= '<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">';
                            $html.= '<ul class="menu-nav">';
                                $html.= '<li class="menu-item menu-item-active">';
                                    $html.= '<a href="'. base_url('admin/Init').'" class="btn btn-light-primary font-weight-bold my-2 my-lg-0">';
                                        $html.= '<i class="mr-1 fad fa-home"></i>';
                                        $html.= '<span class="menu-text">Início</span>';
                                    $html.= '</a>';
                                $html.= '</li>';
                                foreach ($this->areas as $areas) {
                                    $menu = false;
                                    $itemHtmlMenu = '';
                                    $itemTitleMenu = '';
                                    foreach ($areas as $tab => $links) {
                                        if($this->permissionCtrl->getPermissionAreas($links['subItens'], true)) { 
                                            $menu = true;
                                            foreach ($links['subItens'] as $subMenu => $value) {
                                                if ($value['mode'] == 'Report') {
                                                    if ($subMenu == $this->local) {
                                                        $active = true;
                                                        $this->currentTab = $tab;
                                                        $this->currentName = $value['name'];
                                                        $this->currentDescription = $value['description'];
                                                        $this->currentActions = $value['actions'];
                                                    }
                                                    if ($this->isDisplayedItemMenu($value)) { 
                                                        if($this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_GENERATE)) { 
                                                            $itemHtmlMenu.= '<li class="menu-item" aria-haspopup="true">';
                                                                $itemHtmlMenu.= '<a href="'.base_url('admin/'.$subMenu.'/'.$value['mode']).'" alt="'.$value['name'].'" title="'.$value['name'].'" class="menu-link">';
                                                                    $itemHtmlMenu.= '<i class="fad '.$value['icon'].'"></i>';
                                                                    $itemHtmlMenu.= '<span class="menu-text">&nbsp;'.$value['name'].'</span>';
                                                                $itemHtmlMenu.= '</a>';
                                                            $itemHtmlMenu.= '</li>';
                                                            $itemTitleMenu = $tab;
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                        if ($menu && !empty($itemHtmlMenu)) {
                                            $html.= '<li class="menu-item menu-item-submenu menu-item-rel" data-menu-toggle="click" aria-haspopup="true">';
                                                $html.= '<a href="javascript:;" class="menu-link menu-toggle">';
                                                    $html.= '<i class="fad '.$links['icon'].' mr-2"></i>';
                                                    $html.= '<span class="menu-text">'.$itemTitleMenu.'</span>';
                                                    $html.= '<span class="menu-desc"></span>';
                                                    $html.= '<i class="menu-arrow"></i>';
                                                $html.= '</a>';
                                                $html.= '<div class="menu-submenu menu-submenu-classic menu-submenu-left min-w-295px">';
                                                    $html.= '<ul class="menu-subnav">';
                                                        $html.= $itemHtmlMenu;
                                                    $html.= '</ul>';
                                                $html.= '</div>  ';
                                            $html.= '</li>';
                                            $itemHtmlMenu = "";
                                        }
                                    }
                                }
                            $html.= '</ul>';
                        $html.= '</div>';
                    $html.= '</div>';
                    if($active) {
                        $html.='<script>';
                            $html.='$(".nav-link").removeClass("active");';
                            $html.='$(".tab-pane").removeClass("active");';
                            $html.='$(".item-Report").addClass("active");';
                            $html.='$("#Report").addClass("active");';
                        $html.='</script>';
                    }
                }
                $html.= '<style>.active .text-white{color:#181c32 !important}</style>';
            $html.= '</div>';
        $html.= '</div>';
        return $html;
    }
    


    /**
     * Retorna o HTML do MENU sistema para o dropdown
     * 
     * @return string
     */
    function getHtmlSystemMenu() {
        $html = '';
        $html.= '<div class="dropdown">';
            $html.= '<div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px" aria-expanded="false">';
                $html.= '<div class="btn btn-icon btn-hover-transparent-white btn-dropdown btn-lg mr-1">';
                    $html.= '<span class="svg-icon svg-icon-xl">';
                    $html.= '<i class="fad fa-cog"></i>';
                    $html.= '</span>';
                $html.= '</div>';
            $html.= '</div>';
            $html.= '<div class="dropdown-menu p-0 m-0 dropdown-menu-right dropdown-menu-anim-up dropdown-menu-lg">';
                $html.= '<div class="d-flex flex-column flex-center py-10 bgi-size-cover bgi-no-repeat rounded-top bg-primary">';
                    $html.= '<h4 class="text-white font-weight-bold">';
                        $html.= 'Áreas Administrativas';
                    $html.= '</h4>';
                $html.= '</div>';
                $html.= '<div class="row row-paddingless">';
                    foreach ($this->areas as $areas) {
                        foreach ($areas as $tab => $links) {
                            if ($tab == 'Sistema') {
                                $i = 0;
                                foreach ($links['subItens'] as $subMenu => $value) {
                                    if ($value['mode'] != 'Report') {
                                        
                                        if ($subMenu == $this->local) {
                                            $this->currentTab = $tab;
                                            $this->currentName = $value['name'];
                                            $this->currentDescription = $value['description'];
                                            $this->currentActions = $value['actions'];
                                        }
                                        if($this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_CONSULT) || 
                                           $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_INSERT) || 
                                           $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_UPDATE)) {
                                            $html.= '<div class="col-6">';
                                                $html.= '<a href="'.base_url('admin/'.$subMenu.'/'.$value['mode']).'" alt="'.$value['name'].'" title="'.$value['name'].'" class="d-block py-10 px-5 text-center bg-hover-light menu-link border-bottom '. (($i % 2 == 0) ? 'border-right' : '' ).'">';
                                                    $html.= '<span class="svg-icon svg-icon-3x svg-icon-primary">';
                                                        $html.= '<i class="fad '.$value['icon'].' icon-3x text-primary"></i>';
                                                    $html.= '</span>';
                                                    $html.= '<span class="d-block text-dark-75 font-weight-bold font-size-h6 mt-2 mb-1">'.$value['name'].'</span>';
                                                    //$html.= '<span class="d-block text-dark-50 font-size-lg">'.$value['name'].'</span>';
                                                $html.= '</a>';
                                            $html.= '</div>';
                                            $i++;
                                        }
                                    }
                                }
                            }
                        }
                    }
                $html.= '</div>';
            $html.= '</div>';
        $html.= '</div>';
        return $html;
    }
    


    /**
     * Retorna o HTML do botão das notificações 
     * 
     * @param int $numNewNotifications
     * 
     * @return string
     */
    function getHtmlNotificationMenu($numNewNotifications) {

        if($numNewNotifications > 0){
            $badgeNumNotification = '<span class="pulse-ring"></span>
                                     <span class="label label-sm label-rounded label-danger position-absolute" style="top: 0;right: 0;">'.$numNewNotifications.'</span>';
        }else{
            $badgeNumNotification = '';
        }

        $html = '';
        $html = '<div class="topbar-item">
                    <div class="btn btn-icon btn-hover-transparent-white btn-lg mr-1 pulse pulse-light mr-5" id="kt_quick_panel_toggle" alt="Painel Rápido" title="Painel Rápido">
                        <i class="fad fa-bell"></i>'.$badgeNumNotification.' 
                    </div>
                </div>';
                
        return $html;
    }



    /**
     * Método que verifica se a área deve ser exibida baseada nas configurações do arquivo yaml
     * 
     * @param string $field
     * @return boolean isDisplayedItemMenu
     */
    public function isDisplayedItemMenu($field) {
        $display = true;
        $break = false;
        if (@$field['showIf']) {
            list($dataSource, $optionsField) = explode("@", $field['showIf']);
            if (strpos($optionsField, '!=') === false) {
                list($dependentField, $valueDependentField) = explode("=", $optionsField);
                if ($dataSource == "session") {
                    $arrayValueDependentField = explode("|", $valueDependentField);
                    for ($i = 0; $i < count($arrayValueDependentField); $i++) {
                        if ($_SESSION[$dependentField] != trim($arrayValueDependentField[$i]) && !$break) {
                            $display = false;
                        } else {
                            $break = true;
                            $display = true;
                        }
                    }
                }
            } else {
                list($dependentField, $valueDependentField) = explode("!=", $optionsField);
                if ($dataSource == "session") {
                    $arrayValueDependentField = explode("|", $valueDependentField);
                    for ($i = 0; $i < count($arrayValueDependentField); $i++) {
                        if ($_SESSION[$dependentField] == trim($arrayValueDependentField[$i]) && !$break) {
                            $display = false;
                        } else {
                            $break = true;
                            $display = true;
                        }
                    }
                }
            }
        }
        return $display;
    }
    

    
    /**
     * Exibe o menu do bloco administrativo do sistema
     *
     * @return string
     */
    public function getDisplaySystemMenu() {
        return $this->displaySystemMenu;
    }



    /**
     * Exibe o menu de notificações e ações 
     *
     * @return string
     */
    public function getDisplayNotificationMenu() {
        return $this->displayNotificationMenu;
    }


    function groupSubItemsByGroupingInWithPermission($areas) {
        $groupedItems = [];
    
        foreach ($areas as $mainKey => $mainValue) {
            if (isset($mainValue['subItens']) && is_array($mainValue['subItens'])) {
                // Validação de permissão
                if ($this->permissionCtrl->getPermissionAreas($mainValue['subItens'], false)) {
                    foreach ($mainValue['subItens'] as $subMenu => $subValue) {
                        if ($this->isDisplayedItemMenu($subValue)) {
                            if($this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_CONSULT) || 
                                $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_INSERT) || 
                                $this->permissionCtrl->getPermissionArea($subMenu, \Entity\Permission::PERMISSION_UPDATE)) {
                                if (isset($subValue['groupingIn'])) {
                                    $group = $subValue['groupingIn'];
                                    if (!isset($groupedItems[$group])) {
                                        $groupedItems[$group] = [];
                                    }
                                    $groupedItems[$group][$subMenu] = $subValue;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $groupedItems;
    }
}
