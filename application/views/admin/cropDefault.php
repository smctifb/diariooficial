<link href="<?php echo base_url('assets/css/plugins/cropper.bundle.css?t=' . $timestamp) ?>" rel="stylesheet" type="text/css" />
<?php
__loadCMS('GenericCtrl');
__loadCMS('CMSFunctions');
__loadCMS('ActionLogCtrl');

$daoCtrl = new GenericCtrl($_local);
$class = "Entity\\" . $_local;
$instance = new $class();
$reflectionClass = new \ReflectionClass($instance);
$functions = new CMSFunctions();
$value = $daoCtrl->getObjectFromCMS($id);

$visualize = false;
if ($value instanceof $class) {
    $visualize = true;
    $actionLogCtrl = new ActionLogCtrl();
    $actionLogCtrl->saveDetail($_local, $value);
}
?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <?php if ($visualize) { ?>
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Recorte de Imagens</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Retornar a Lista" alt="Retornar a Lista">
                            <i class="flaticon2-refresh-button"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="mb-3">
                                <img id="image" src="<?php echo base_url('uploads/' . $CMSApp->getUploadFolder() . '/' . $value->getId() . '/' . $value->getImagem()) ?>" alt="Recordar Imagem" />
                            </div>
                            <div id="cropper-buttons">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary mb-3" data-method="zoom" data-option="0.1" title="Zoom In">
                                        <span data-toggle="tooltip" title="cropper.zoom(0.1)">
                                            <span class="fa fa-search-plus"></span>
                                        </span>
                                    </button>
                                    <button type="button" class="btn btn-primary mb-3" data-method="zoom" data-option="-0.1" title="Zoom Out">
                                        <span title="cropper.zoom(-0.1)">
                                            <span class="fa fa-search-minus"></span>
                                        </span>
                                    </button>
                                </div>

                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary mb-3" data-method="rotate" data-option="-45" title="Rotate Left">
                                        <span data-toggle="tooltip" title="cropper.rotate(-45)">
                                            <span class="fa fa-undo-alt"></span>
                                        </span>
                                    </button>
                                    <button type="button" class="btn btn-primary mb-3" data-method="rotate" data-option="45" title="Rotate Right">
                                        <span data-toggle="tooltip" title="cropper.rotate(45)">
                                            <span class="fa fa-redo-alt"></span>
                                        </span>
                                    </button>
                                </div>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary mb-3" data-method="reset" title="Reset">
                                        <span data-toggle="tooltip" title="cropper.reset()">
                                            <span class="fa fa-sync-alt"></span>
                                        </span>
                                    </button>
                                </div>
                                <div class="btn-group btn-group-crop float-right">
                                    <button type="button" data-toggle="modal" data-target="#getCroppedCanvasModal" class="btn btn-success mb-3" data-method="getCroppedCanvas" id="btnRecortar" data-option="{ &quot;maxWidth&quot;: 340, &quot;maxHeight&quot;: 227 }">
                                        <span data-toggle="tooltip" title="Recortar">
                                            Recortar
                                        </span>
                                    </button>
                                </div>
                                <div class="modal fade cropper-cropped" id="getCroppedCanvasModal" role="dialog" data-backdrop="static" aria-hidden="true" aria-labelledby="getCroppedCanvasTitle" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="getCroppedCanvasTitle">Imagem Recortada</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                </button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <input type="hidden" name="_prefix" id="_prefix" value="" />
                                                <input type="hidden" name="data" id="data" value="" />
                                                <input type="hidden" name="_width" id="_width" value="" />
                                                <input type="hidden" name="_height" id="_height" value="" />
                                                <input type="hidden" name="_count" id="_count" value="1" />
                                                <input type="hidden" name="_total" id="_total" value="" />
                                                <div class="image">
                                                    
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" data-dismiss="modal" class="btn btn-light-danger">
                                                    Refazer Recorte
                                                </button>
                                                <button type="button" class="btn btn-light-success">
                                                    Confirmar Recorte
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card-body px-5 mt-0 pt-0">
                                <div class="navi navi-hover navi-active navi-link-rounded navi-bold navi-icon-center navi-light-icon">
                                    <div class="navi-section mb-2 font-size-h6 font-weight-bold pb-0 mt-0">
                                        Recortes
                                    </div>
                                    <?php
                                    $formats = $CMSApp->getOptionValue('images');
                                    $widthInitial = '';
                                    $heightInitial = '';
                                    $prefixInitial = '';
                                    $total = count($formats);
                                    $i = 1;
                                    ?>
                                    <?php foreach ($formats as $field => $options) { ?>
                                        <?php
                                        $exists = $daoCtrl->existsImage($value, $field);
                                        if ($i == 1) {
                                            $widthInitial = $options['width'];
                                            $heightInitial = $options['height'];
                                            $prefixInitial = $field;
                                        }
                                        ?>
                                        <div class="navi-item my-2">
                                            <a href="javascript:;" class="navi-link <?php echo $exists ? 'label-light-primary' : 'label-light-danger' ?> btnCropMask <?php echo $i == 1 ? 'selectedMask' : '' ?>" id="btn<?php echo $field ?>" data-count="<?php echo $i ?>" data-total="<?php echo $total ?>" data-prefix="<?php echo $field ?>" data-width="<?php echo $options['width'] ?>" data-height="<?php echo $options['height'] ?>" title="Mostrar Máscara: <?php echo $field ?>" alt="Mostrar Máscara: <?php echo $field ?>">
                                                <span class="navi-icon mr-4">
                                                    <i class="fa fa-genderless <?php echo $exists ? 'text-primary' : 'text-danger' ?>"></i>
                                                </span>
                                                <span class="navi-text font-weight-bolder font-size-lg">
                                                    <?php echo $field ?>
                                                </span>
                                                <span class="navi-label">
                                                    <span class="label label-rounded <?php echo $exists ? 'label-light-primary' : 'label-light-danger' ?> font-weight-bolder">
                                                        <i class="<?php echo $exists ? 'fas fa-check-circle text-primary' : 'far fa-times-circle text-danger' ?>"></i>
                                                    </span>
                                                </span>
                                            </a>
                                        </div>
                                        <?php $i++;
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script src="<?php echo base_url('assets/js/plugins/cropper.bundle.js?t=' . $timestamp) ?>"></script>            
            <script>
                $("#btnCrop").attr("data-option", '{"maxWidth": <?php echo $widthInitial ?>, "maxHeight": <?php echo $heightInitial ?>}');
                $("#_prefix").val('<?php echo $prefixInitial ?>');
                $("#_width").val(<?php echo $widthInitial ?>);
                $("#_height").val(<?php echo $heightInitial ?>);
                $("#_total").val(<?php echo $total ?>);

                var image = document.getElementById('image');

                var options = {
                    cropBoxResizable: true,
                    aspectRatio: <?php echo $widthInitial ?> / <?php echo $heightInitial ?>,
                    minCropBoxWidth: <?php echo $widthInitial ?>,
                    minCropBoxHeight: <?php echo $heightInitial ?>,
                    data: {
                        width: <?php echo $widthInitial ?>,
                        height: <?php echo $heightInitial ?>
                    }
                };
                const formData = new FormData();
                var cropper = new Cropper(image, options);
                var buttons = document.getElementById('cropper-buttons');
                var methods = buttons.querySelectorAll('[data-method]');
                methods.forEach(function (button) {
                    button.addEventListener('click', function (e) {
                        var method = button.getAttribute('data-method');
                        var option = button.getAttribute('data-option');
                        var option2 = button.getAttribute('data-second-option');

                        try {
                            option = JSON.parse(option);
                        } catch (e) {
                        }

                        var result;
                        if (!option2) {
                            result = cropper[method](option, option2);
                        } else if (option) {
                            result = cropper[method](option);
                        } else {
                            result = cropper[method]();
                        }

                        if (method === 'getCroppedCanvas') {
                            //$("#data").val(cropper.getCroppedCanvas().toDataURL());
                            
                            var modal = document.getElementById('getCroppedCanvasModal');
                            var modalBody = modal.querySelector('.modal-body .image');
                            modalBody.innerHTML = '';
                            modalBody.appendChild(result);
                            
                            cropper.getCroppedCanvas().toBlob((blob) => {
                                $("#data").val(blob);
                                formData.append('image', blob, $("#_prefix").val()+'.jpg');
                            });
                        }
                    });
                });
                
                $('#getCroppedCanvasModal').on('show.bs.modal', function (event) {
                    $(".modal-footer .btn-light-success").on("click", function(){
                        KTApp.blockPage({state: "danger"});
                        
                        formData.append('_action', "cropper");
                        formData.append('_lc',  "<?php echo $_local ?>");
                        formData.append('_id',  <?php echo $id ?>);
                        formData.append('_prefix', $("#_prefix").val());
                        formData.append('_width', $("#_width").val());
                        formData.append('_height', $("#_height").val());
                        
                        $.ajax({
                            url: '<?php echo base_url('cropper') ?>',
                            method: 'POST',
                            processData: false,
                            contentType: false,
                            data: formData
                        }).done(function (result) {
                            KTApp.unblockPage();
                            result = $.parseJSON(result);
                            if (result != null && result.status != null && result.status != undefined) {
                                if (result.status == true || result.status == 'true') {
                                    
                                    $('#btn'+$("#_prefix").val()+' .navi-icon i').removeClass("text-danger text-primary").addClass("text-success");
                                    $('#btn'+$("#_prefix").val()+' .navi-label .label').removeClass("label-light-danger label-light-primary").addClass("label-light-success");
                                    $('#btn'+$("#_prefix").val()+' .navi-label .label i').removeClass("text-danger text-primary far fa-times-circle").addClass("text-success fas fa-check-circle");
                                    
                                    if ($("#_count").val() < $("#_total").val()) {
                                        $('#getCroppedCanvasModal').modal('hide');
                                        $("[data-count="+(parseInt($("#_count").val()) + 1)+"]").click();
                                    } else {
                                        Swal.fire({
                                            title: "Parabéns",
                                            html: "Você efetuou todos os recortes!",
                                            icon: "success",
                                            buttonsStyling: !1,
                                            confirmButtonText: "OK!",
                                            customClass: {
                                                confirmButton: "btn font-weight-bold btn-light-primary"
                                            }
                                        }).then(function (result) {
                                            KTApp.blockPage({state: "danger"});
                                            $(location).attr('href', '<?php echo base_url('admin/'.$_local.'/List') ?>');
                                        });
                                    }
                                } else {
                                    Swal.fire({
                                        html: "Houve um erro no RECORTE / UPLOAD da image!",
                                        icon: "error",
                                        buttonsStyling: !1,
                                        confirmButtonText: "OK, entendi!",
                                        customClass: {
                                            confirmButton: "btn font-weight-bold btn-light-primary"
                                        }
                                    });
                                }
                            } else {
                                Swal.fire({
                                    text: "Ocorreu um erro no sistema. Entre em contato com o suporte",
                                    icon: "error",
                                    buttonsStyling: !1,
                                    confirmButtonText: "OK, entendi!",
                                    customClass: {
                                        confirmButton: "btn font-weight-bold btn-light-primary"
                                    }
                                });
                            }
                        }).fail(function (jqXHR, textStatus, msg) {
                            KTApp.unblockPage();
                            Swal.fire({
                                text: msg,
                                icon: "error",
                                buttonsStyling: !1,
                                confirmButtonText: "OK, entendi!",
                                customClass: {
                                    confirmButton: "btn font-weight-bold btn-light-primary"
                                }
                            });
                        });
                    });
                });
                $(".btnMaskCrop").click(function () {
                    KTApp.blockPage({state: "danger"});
                    $(".btnMaskCrop").removeClass("selectedMask");
                    $(this).addClass("selectedMask");
                    cropper.destroy();
                    var width = parseInt($(this).attr("data-width"));
                    var height = parseInt($(this).attr("data-height"));
                    var prefix = $(this).attr("data-prefix"); 
                    var _count = parseInt($(this).attr("data-count"));
                    var _total = parseInt($(this).attr("data-total"));
                    
                    $("#_prefix").val(prefix);
                    $("#btnCrop").attr("data-option", '{"maxWidth": ' + width + ', "maxHeight": ' + height + '}');
                    $("#_width").val(width);
                    $("#_height").val(height);
                    $("#_count").val(_count);
                    $("#_total").val(_total);
                    
                    options = {
                        cropBoxResizable: true,
                        aspectRatio: width / height,
                        minCropBoxWidth: width,
                        minCropBoxHeight: height,
                        data: {
                            width: width,
                            height: height
                        }
                    };
                    cropper = new Cropper(image, options);
                    KTApp.unblockPage();
                });
            </script>            
        <?php } else { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-custom alert-light-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">
                            Você não possui autorização para visualizar esse Registro!
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<style>
    .selectedMask {
        background-color: #f3f6f9;
    }
    .selectedMask .navi-text {
        color: #3699ff !important;
    }
</style>