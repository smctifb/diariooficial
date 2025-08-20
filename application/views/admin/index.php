<?php
__loadCMS("CMSApp");
__loadCMS("CMSMenu");
__loadCMS("PermissionCtrl");
__loadCMS("Date");
$CMSMenu = new CMSMenu($_local);
$permission = new PermissionCtrl();
$date = new Date();
if ($_local != 'Init' && $_local != 'Support' && $_local != 'Faq' && $_local != 'Quantitative' && $_local != 'RequestGuide') { 
    if (isset($_local) && isset($md) && $md == 'List') {
        $CMSApp = new CMSApp($_local);
        $permissionList = false;
        if ($permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_UPDATE) || 
            $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_CONSULT) || 
            $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_INSERT)) {
            $permissionList = true;
        }
        if ($permissionList) {
            if ($CMSApp->getOptionValue('listFile') != null) {
                $pageInclude = $CMSApp->getOptionValue('listFile') . ".php";
            } else {
                $pageInclude = "listDefault.php";
            }
        } else {
            redirect(base_url() . 'admin/Init', 'location');
        }
    } else if (isset($_local) && isset($md) && $md == 'Form') {
        $CMSApp = new CMSApp($_local);
        $permissionForm = false;
        if ($id == null && $CMSApp->getOptionValue('showAddButton') && $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_INSERT)) {
            $permissionForm = true;
        } else if ($id != null && $CMSApp->getOptionValue('showEditButton') && $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_UPDATE)) {
            $permissionForm = true;
        } else if($id != null && $CMSApp->getOptionValue('showExtraInfoButton')) {
            $permissionForm = true;
        }
        if ($permissionForm) {
            // verifica a existência de um formulário específico para o nível de acesso 
            if($CMSApp->getOptionValue('formFile'.$_SESSION['level'])){
                $pageInclude = $CMSApp->getOptionValue('formFile'.$_SESSION['level']) . ".php";
            }else{
                if ($CMSApp->getOptionValue('formFile') != null) {
                    $pageInclude = $CMSApp->getOptionValue('formFile') . ".php";
                } else {
                    $pageInclude = "formDefault.php";
                }
            }
            
        } else {
            redirect(base_url() . 'admin/Init', 'location');
        }
    } else if (isset($_local) && isset($md) && $md == 'Crop') {
        $CMSApp = new CMSApp($_local);
        $permissionForm = false;
        if ($id != null && 
            (($CMSApp->getOptionValue('showEditButton') && $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_UPDATE)) || 
              ($CMSApp->getOptionValue('showAddButton') && $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_INSERT)))) {
            $permissionForm = true;
        }
        if ($permissionForm) {
            $pageInclude = "cropDefault.php";        
        } else {
            redirect(base_url() . 'admin/Init', 'location');
        }
    } else if (isset($_local) && isset($md) && $md == 'Report') {
        if ($permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_GENERATE)) {
            $CMSApp = new CMSApp($_local, true);
            $pageInclude = "reportDefault.php";
        } else {
            redirect(base_url() . 'admin/Init', 'location');
        }
    } else if (isset($_local) && isset($md) && $md == 'Profile') { 
        $pageInclude = "viewProfile.php";
    } else if (isset($_local) && isset($md) && $md == 'Config') {
        redirect(base_url() . 'admin/Init', 'location');
    } else if (isset($_local) && isset($md) && $md == 'Detail') {
        $CMSApp = new CMSApp($_local);
        if ($permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_CONSULT)) {
            if ($CMSApp->getOptionValue('viewDetail') != null) {
                $pageInclude = $CMSApp->getOptionValue('viewDetail') . ".php";
            } else {
                $pageInclude = "detailDefault.php";
            }
        } else {
            redirect(base_url() . 'admin/Init', 'location');
        }
    } else {
        $pageInclude = "404.php";
    }
} else if ($_local == 'Support') {
    $pageInclude = "viewSupport.php";
} else if ($_local == 'Faq') {
    $pageInclude = "viewFaq.php";
} else if ($_local == 'Quantitative'){ 
    $pageInclude = "viewQuantitative.php";          
} else if($_local == 'RequestGuide') {
    $pageInclude = "viewRequestGuide.php";
} else {
    $pageInclude = "viewInit.php";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <?php include "mod_head.php" ?>
        <?php include "mod_scripts.php" ?>
    </head>
    <body id="kt_body" class="header-fixed header-mobile-fixed header-bottom-enabled">
        <?php include "mod_header_mobile.php" ?>
        <div class="d-flex flex-column flex-root">
            <div class="d-flex flex-row flex-column-fluid page">
                <div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">
                    <?php include "mod_header.php" ?>
                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                        <?php include "mod_sub_header.php" ?>

                        <?php include $pageInclude; ?>
                    </div>
                    <?php include "mod_footer.php" ?>
                </div>
            </div>
        </div>
        <?php include "mod_menu_profile.php" ?>
        <?php include "mod_quick_panel.php" ?>
        <?php include "mod_modal.php" ?>
        <script src="<?php echo base_url('assets/js/reception.js?v='.JS_VERSION.'') ?>"></script>
        <input type="hidden" id="userLevel" value="<?php echo $this->session->level ?>">
    </body>
</html>