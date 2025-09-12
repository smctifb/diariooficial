<?php
    __loadCMS('CMSListDefault');
    __loadCMS('CMSSearchForm');
    $table = new CMSListDefault($CMSApp->getFields(), $_local);
    $CMSSearchForm = new CMSSearchForm($CMSApp->getFields(), $_local);
?>
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <!--begin::Card-->
        <div class="card card-custom">
            <!--begin::Header-->
            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                <div class="card-title">
                    <h3 class="card-label">
                        <?php echo $CMSMenu->getCurrentName(); ?>
                        <span class="d-block text-muted pt-2 font-size-sm">
                            Listagem de Registros 
                        </span>
                    </h3>
                </div>
                <div class="card-toolbar d-print-none">
                    <a href="javascript:;" id="btnAdvancedSearch" class="btn btn-light-primary btn-lg font-weight-bolder mr-2">
                        <i class="fad fa-search"></i> Pesquisar
                    </a>
                    
                    <?php if ($CMSApp->getOptionValue('showAddButton') && $permission->getPermissionArea($_local, \Entity\Permission::PERMISSION_INSERT)) { ?>
                        <a href="<?php echo base_url('admin/' . $_local . '/Form/') ?>" class="btn btn-primary btn-lg btn-add-register font-weight-bolder">
                            <i class="fad fa-plus-circle"></i> Novo Registro
                        </a>
                    <?php } ?>      
                   
                </div>
            </div>
            <!--end::Header-->
            
            <!--begin::Body-->
            <div class="card-body">
                <div class="card card-custom gutter-b example example-compact bg-light-primary-2 card-border border-primary" id="advancedSearch">
                    <div class="card-header border-primary">
                        <div class="card-title">
                            <span class="card-icon">
                                <i class="fad fa-search text-primary "></i>
                            </span>
                            <h3 class="card-label">
                                Pesquisa Avançada
                                <small class="text-dark-75"><br>Informe os parâmetros abaixo para realizar a busca</small>
                            </h3>
                        </div>
                    </div>
                    <!--begin::Form-->
                    <form class="form" id="advancedSearchForm" method="POST">
                        <div class="card-body">
                            <div class="form-group row">
                                <?php echo $CMSSearchForm->getSearchForm() ?>
                            </div>
                        </div>
                        <div class="card-footer bg-light-primary-2 border-primary">
                            <div class="row">
                                <div class="col-lg-6">
                                    <?php if ($CMSApp->getOptionValue('exportResults')) {?>
                                        <button type="button" class="btn btn-light-info btn-sm font-weight-bolder btExportSearch"><i class="fad fa-file-csv"></i> Exportar CSV</button>
                                    <?php }?>
                                </div>
                                <div class="col-lg-6 text-lg-right">
                                  
                                    <button type="reset" class="btn btn-light-primary btn-sm font-weight-bolder btResetSearch"><i class="fad fa-layer-minus"></i> Limpar Filtros</button>
                                    <button type="button" class="btn btn-primary font-weight-bolder btAdvancedSearch"><i class="fad fa-search"></i> Buscar</button>
                                 
                                </div>
                            </div>
                        </div>
                    </form>
                    <form id="exportForm" name="exportForm" action="<?php echo base_url('export/' . trim($_local)) ?>" style="display: none" method="POST" target="_blank">
                        <input type="hidden" name="query" id="query"/>
                    </form>
                    <!--end::Form-->
                </div>
                
                <!--begin: Datatable-->
                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable"></div>
                <!--end: Datatable-->
            </div>
            <!--end::Body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->
</div>

<script>
    var searchParams = JSON.parse('<?php echo json_encode($searchParams); ?>');
    var subMode  = '<?php echo $subMode;?>';
 
    $(document).ready(function () {

        $.each(searchParams, function(key, value) {
            var element = $('#' + key);
            if (element.length) { console.log(element);
                element.val(value);
                if (element.length && element.hasClass('select2-hidden-accessible')) {
                    element.val(value).trigger('change');
                    element.select2().trigger('change');
                }
            }
        });
        
        $('#advancedSearch').slideUp(200);
        $('body').on('click', '#btnAdvancedSearch', function () {
            if ($('#advancedSearch').is(':visible')) {
                $('#advancedSearch').slideUp(200);
            } else {
                $('#advancedSearch').slideDown(200);
            }
        });
        
        $(".btn-add-register").click(function () {
            KTApp.blockPage({state: "danger"});
        });
        
        var datatable = $('#kt_datatable').KTDatatable({
            data: {
                saveState: false,
                type: 'remote',
                source: {
                    read: {
                        url: '<?php echo base_url('ajax/list') ?>',
                        method: 'POST',
                        params: {
                            _lc: '<?php echo trim($_local) ?>',
                            query: function() {
                                var query = {};
                                $('#advancedSearchForm input, #advancedSearchForm select').each(function (index) {
                                    var input = $(this);
                                    if (input.attr('type') == 'checkbox') {
                                        if ($(this).is(':checked')) {
                                            query[input.attr('id')] = 'S';
                                        }
                                    } else {                                
                                        query[input.attr('id')] = input.val();
                                    }
                                });
                                return JSON.stringify(query);
                            }
                        }
                    }
                },
                pageSize: <?php echo $table->getResultByPage() ?>,
                serverPaging: true,
                serverFiltering: true,
                serverSorting: false
            },
            columns: <?php echo $table->getGridThead() ?>,
            layout: {
                scroll: !1,
                footer: !1,
                spinner: {
                    message: "Aguarde Carregando..."
                }
            },
            sortable: false,
            pagination: true,
            translate: {
                records: {
                    processing: "Processando...",
                    noRecords: "Nenhum Registro Encontrado"
                },
                toolbar: {
                    pagination: {
                        items: {
                            default: {
                                first: 'Primeiro',
                                prev: 'Anterior',
                                next: 'Próximo',
                                last: 'Último',
                                more: 'Mais Páginas',
                                input: 'Número da Página',
                                select: 'Selecione o tamanho'
                            },
                            info: 'Exibindo {{start}} - {{end}} de {{total}} registros'
                        }
                    }
                }
            }
        });

        datatable.on('click', '.btnEdit', function () {
            KTApp.blockPage({state: "danger"});
        });
        datatable.on('click', '.btnDetail', function () {
            KTApp.blockPage({state: "danger"});
        }); 
        datatable.on('click', '.btnDelete', function () {
            var id = $(this).attr('id');
            Swal.fire({
                title: "Você tem certeza?",
                text: "Você não será capaz de reverter isso!",
                icon: "error",
                showCancelButton: true,
                confirmButtonText: "Sim, excluir",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-danger",
                    cancelButton: "btn font-weight-bold btn-light"
                }
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        type: "GET",
                        url: '<?php echo base_url('delete/'.$_local.'/') ?>' + id
                    }).done(function (result) {
                        
                        result = $.parseJSON(result);
                        if (result != null && result.status != null && result.status != undefined) {

                            if(result.status === true){
                                Swal.fire({
                                    title: "Excluído!",
                                    text: "Registro excluído com sucesso.",
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "OK, obrigado!",
                                    customClass: {
                                        confirmButton: "btn font-weight-bold btn-light-primary"
                                    }
                                }).then((function () {
                                    datatable.reload();
                                }));
                            }else{
                                Swal.fire({
                                    title: "Oops!",
                                    text: result.error.message,
                                    icon: "warning",
                                    buttonsStyling: !1,
                                    confirmButtonText: "OK, entendi!",
                                    customClass: {
                                        confirmButton: "btn font-weight-bold btn-light-warning"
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
                                    confirmButton: "btn font-weight-bold btn-light-warning"
                                }
                            });
                        }
                    }).fail(function (jqXHR, textStatus, msg) {
                        Swal.fire({
                            text: msg,
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "OK, entendi!",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light-warning"
                            }
                        });
                    });
                }
            });
        });
        datatable.on('click', '.btnCancel', function () {
            var id = $(this).attr('id');
            Swal.fire({
                title: "Deseja continuar ?",
                text: "Esta ação realizará o cancelamento deste registro!",
                icon: "error",
                showCancelButton: true,
                confirmButtonText: "Sim, continuar",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-danger",
                    cancelButton: "btn font-weight-bold btn-light"
                }
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        type: "GET",
                        url: '<?php echo base_url('cancel/'.$_local.'/') ?>' + id
                    }).done(function (result) {
                        result = $.parseJSON(result);
                        if (result != null && result.status != null && result.status != undefined) {
                            if(result.status === true){
                                Swal.fire({
                                    title: "Cancelado!",
                                    text: "Registro cancelado com sucesso.",
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "OK!",
                                    customClass: {
                                        confirmButton: "btn font-weight-bold btn-light-primary"
                                    }
                                }).then((function () {
                                    datatable.reload();
                                }));
                            }else{
                                Swal.fire({
                                    title: "Oops!",
                                    text: result.error.message,
                                    icon: "warning",
                                    buttonsStyling: !1,
                                    confirmButtonText: "OK, entendi!",
                                    customClass: {
                                        confirmButton: "btn font-weight-bold btn-light-warning"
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
                                    confirmButton: "btn font-weight-bold btn-light-warning"
                                }
                            });
                        }
                    }).fail(function (jqXHR, textStatus, msg) {
                        Swal.fire({
                            text: msg,
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "OK, entendi!",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light-warning"
                            }
                        });
                    });
                }
            });
        });

        datatable.on('click', '.btn-action-modal', function(){
            actionModalGeneric($(this));
        });
        
        $(".btAdvancedSearch").click(function () {
            datatable.reload();
        });

        $(".btExportSearch").click(function () {
            var query = {};
            $('#advancedSearchForm input, #advancedSearchForm select').each(function (index) {
                var input = $(this);
                if (input.attr('type') == 'checkbox') {
                    if ($(this).is(':checked')) {
                        query[input.attr('id')] = 'S';
                    }
                } else {                                
                    query[input.attr('id')] = input.val();
                }
            });
            $("#query").val(JSON.stringify(query));
            $("#exportForm").submit();
        });

        var t;
        t = KTUtil.isRTL() ? {
            leftArrow: "<i class=\"fad fa-angle-right\"></i>",
            rightArrow: "<i class=\"fad fa-angle-left\"></i>"
        } : {
            leftArrow: "<i class=\"fad fa-angle-left\"></i>",
            rightArrow: "<i class=\"fad fa-angle-right\"></i>"
        };
        $(".rangeDate").datepicker({
            rtl: KTUtil.isRTL(),
            language: 'pt-BR',
            keyboardNavigation: false,
            todayHighlight: true,
            templates: t
        });
        
        $(".select2-container").css( "width", "100%" );

        <?php
            if ($CMSApp->getOptionValue("initListing") != null) {
                echo $CMSApp->getOptionValue("initListing") . "();";
            }
        ?>
    });
  
</script>
<script src="<?php echo base_url('assets/js/additionalActions.js?v='.JS_VERSION.'') ?>"></script>
<script src="<?php echo base_url('assets/js/listFunctions.js?v='.JS_VERSION.'') ?>"></script>
<script src="<?php echo base_url('assets/js/applicationModal.js?v='.JS_VERSION.'') ?>"></script>