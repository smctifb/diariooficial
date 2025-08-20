<div class="column">
    <div class="card-title">
        <h4><?php echo $timelineHeader ?></h4>
    </div>

    <div class="timeline timeline-5">
        <div class="timeline timeline-5">
            <div class="timeline-items">
                <?php foreach ($timelineArray as $tmlItem): ?>
                    <!--begin::Item-->
                    <div class="timeline-item">
                        <!--begin::ItemIcon-->
                        <div class="timeline-media bg-light-<?php echo $tmlItem['color'] ?>">
                            <span class="svg-icon-<?php echo $tmlItem['color'] ?> svg-icon-md">
                                <i class="text-<?php echo $tmlItem['color'] ?> <?php echo $tmlItem['icon'] ?>"></i>
                            </span>
                        </div>
                        <!--end::ItemIcon-->

                        <!--begin::Info-->
                        <div class="timeline-desc timeline-desc-light-<?php echo $tmlItem['color'] ?>">
                            <span class="font-weight-bolder text-<?php echo $tmlItem['color'] ?>"><?php echo $tmlItem['date'] ?></span>
                            <p class="font-weight-normal text-dark-50 pb-2 text-hover-<?php echo $tmlItem['color'] ?>">
                                <?php echo $tmlItem['text'] ?>
                            </p>
                        </div>
                        <!--end::Info-->
                    </div>
                    <!--end::Item-->
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>