<?php
    __loadCMS("NotificationCtrl");
    $notificationCtrl = new NotificationCtrl();
?>

<div id="kt_quick_panel" class="offcanvas offcanvas-right pt-5 pb-10">
    <!--begin::Header-->
    <div class="offcanvas-header offcanvas-header-navs d-flex align-items-center justify-content-between mb-5">
        <ul class="nav nav-bold nav-tabs nav-tabs-line nav-tabs-line-3x nav-tabs-primary flex-grow-1 px-10" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#newNotifications">Novas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#viewedNotifications">Visualizadas</a>
            </li>
        </ul>
        <div class="offcanvas-close mt-n1 pr-5">
            <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="kt_quick_panel_close">
                <i class="ki ki-close icon-xs text-muted"></i>
            </a>
        </div>
    </div>
    <!--end::Header-->
    <!--begin::Content-->
    <div class="offcanvas-content px-10">
        <div class="tab-content">
            <!--begin::Tabpane-->
            <div class="tab-pane fade pt-3 pr-5 mr-n5 show active" id="newNotifications" role="tabpanel">
                <div class="navi navi-icon-circle navi-spacer-x-0">
                    <h5 class="font-weight-bold mb-5">Novas Notificações</h5>
                    <div class="scroll pr-7 mr-n7" data-scroll="true" data-height="740" data-mobile-height="200">
                        <?php if ($newNotifications != null && count($newNotifications) > 0) {?>
                            <?php foreach ($newNotifications as $newNotification) {  ?>
                                <div class="d-flex align-items-center rounded p-5 mb-5 bg-light-primary notification_id_<?php echo $newNotification->getId(); ?>" style="cursor: pointer">
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <a href="<?php echo $notificationCtrl->generateNotificationLink($newNotification)?>" class="font-weight-bold text-primary text-hover-primary font-size-lg mb-1">
                                            <?php echo $newNotification->getTitle(); ?>
                                        </a>
                                        <span class="font-size-sm text-dark">
                                            <?php echo $newNotification->getMessage(); ?>
                                        </span>
                                        <span class="font-size-xs text-dark-50 mt-3">
                                            <i class="fad fa-calendar-day"></i> <?php echo $newNotification->getCreatedAt()->format('d/m/Y H:i')?>
                                        </span>
                                    </div>
                                </div>

                                
                            <?php } ?>
                        <?php } else { ?>
                            <a class="navi-item">
                                <div class="navi-link rounded">
                                    <div class="symbol symbol-50 mr-3">
                                        <div class="symbol-label">
                                            <i class="fad fa-folder-open text-primary"></i>                                        
                                        </div>
                                    </div>
                                    <div class="navi-text">
                                        <div class="text-muted">
                                            Você não possui nenhum nova notificação.
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="d-flex flex-center pt-7">
                        <a href="<?php echo base_url('admin/Notification/List') ?>" class="btn btn-light-success font-weight-bold text-center">Ver todas</a>
                    </div>
                </div>
            </div>
            <!--end::Tabpane-->
            <!--begin::Tabpane-->
            <div class="tab-pane fade pt-2 pr-5 mr-n5" id="viewedNotifications" role="tabpanel">
                <!--begin::Nav-->
                <div class="navi navi-icon-circle navi-spacer-x-0">
                    <h5 class="font-weight-bold mb-5">Notificações Visualizadas</h5>
                    <div class="scroll pr-7 mr-n7" data-scroll="true" data-height="740" data-mobile-height="200">
                        <?php if ($viewedNotifications != null && count($viewedNotifications) > 0) {?>
                            <?php foreach ($viewedNotifications as $viewedNotification) {  ?>
                                <div class="d-flex align-items-center rounded p-5 mb-5 bg-light-primary notification_id_<?php echo $viewedNotification->getId(); ?>" style="cursor: pointer">
                                    <div class="d-flex flex-column flex-grow-1 mr-2">
                                        <a href="<?php echo $notificationCtrl->generateNotificationLink($viewedNotification)?>" class="font-weight-bold text-primary text-hover-primary font-size-lg mb-1">
                                            <?php echo $viewedNotification->getTitle(); ?>
                                        </a>
                                        <span class="font-size-sm text-dark">
                                            <?php echo $viewedNotification->getMessage(); ?>
                                        </span>
                                        <span class="font-size-xs text-dark-50 mt-3">
                                            <i class="fad fa-calendar-day"></i> <?php echo $viewedNotification->getCreatedAt()->format('d/m/Y H:i')?>
                                            <i class="fad fa-calendar-check ml-2"></i> <?php echo $viewedNotification->getViewedDt()->format('d/m/Y H:i')?>
                                        </span>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <a class="navi-item">
                                <div class="navi-link rounded">
                                    <div class="symbol symbol-50 mr-3">
                                        <div class="symbol-label">
                                            <i class="fad fa-folder-open text-primary"></i>                                       
                                        </div>
                                    </div>
                                    <div class="navi-text">
                                        <div class="text-muted">
                                            Você não possui nenhum nova notificação.
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>
                <!--end::Nav-->
            </div>
            <!--end::Tabpane-->
        </div>
    </div>
    <!--end::Content-->
</div>