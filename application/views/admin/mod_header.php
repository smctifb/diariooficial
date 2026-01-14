<div id="kt_header" class="header flex-column header-fixed d-print-none">
    <div class="header-top">
        <div class="container">
            <div class="d-none d-lg-flex align-items-center mr-3">
                <a href="<?php echo base_url('admin/Init') ?>" class="grid-logo">
                    <img alt="Logo" src="<?php echo base_url('assets/media/logo_single_mini.png') ?>" class="logo-single max-h-30px mt-5" />
                    <img alt="Logo" src="<?php echo base_url('assets/media/logo_summed.png') ?>" class="logo-summed max-h-30px mt-5" />
                </a>
                <?php echo $CMSMenu->getHtmlDesktopMenu(); ?>
            </div>
            <div class="topbar">
               
                <?php if ($CMSMenu->getDisplaySystemMenu()) { ?>
                    <?php echo $CMSMenu->getHtmlSystemMenu(); ?>                            
                <?php } ?>

                <?php if ($CMSMenu->getDisplayNotificationMenu()) { ?>
                    <?php echo $CMSMenu->getHtmlNotificationMenu($numNewNotifications); ?>                            
                <?php } ?>
                <div class="topbar-item max-w-265px">
                    <div class="btn btn-icon btn-hover-transparent-white w-sm-auto d-flex align-items-center btn-lg px-2" id="kt_quick_user_toggle">
                        <div class="d-flex flex-column text-right pr-sm-3">
                            <span class="text-white opacity-50 font-weight-bold font-size-sm d-none d-sm-inline">
                                <?php echo getStringAccessLevel($this->session->person->level) ?>
                            </span>
                            <span class="text-white font-weight-bolder font-size-sm d-none d-sm-inline">
                                <?php echo $this->session->person->name ?>
                            </span>
                        </div>
                        <span class="symbol symbol-35">
                            <span class="symbol-label font-size-h5 font-weight-bold text-white bg-white-o-30">
                                <?php echo strtoupper(substr($this->session->person->name, 0, 1)) ?>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-bottom">
        <div class="container">
            <?php echo $CMSMenu->getHtmlMenu(); ?>
        </div>
    </div>
</div>