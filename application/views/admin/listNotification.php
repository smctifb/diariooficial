<?php
__loadCMS('CMSListDefault');
__loadCMS('CMSSearchForm');
$table = new CMSListDefault($CMSApp->getFields(), $_local);
$CMSSearchForm = new CMSSearchForm($CMSApp->getFields(), $_local);
?>
<div class="d-flex flex-column-fluid">
    <div class="container">
        <div class="d-flex flex-row">
            <div class="flex-row-fluid d-block" id="kt_inbox_list">
                <!--begin::Card-->
                <div class="card card-custom card-stretch">
                    <!--begin::Header-->
                    <div class="card-header row row-marginless align-items-center flex-wrap py-5 h-auto">
                        <!--begin::Toolbar-->
                        <div class="col-12 col-sm-6 col-xxl-4 order-2 order-xxl-1 d-flex flex-wrap align-items-center">
                            <div class="d-flex align-items-center mr-1 my-2">
                                <label data-inbox="group-select" class="checkbox checkbox-inline checkbox-primary mr-3">
                                    <input type="checkbox" />
                                    <span class="symbol-label"></span>
                                </label>
                                <span data-inbox="refresh" id="refresh" data-page="1" class="btn btn-clean btn-icon btn-sm mr-2" data-toggle="tooltip" title="Recarregar a Lista">
                                    <i class="ki ki-refresh icon-1x"></i>
                                </span>
                            </div>
                            <div class="d-flex align-items-center mr-1 my-2">
                                <span class="btn btn-default btn-icon btn-sm mr-2" data-inbox="exclude" data-toggle="tooltip" title="Apagar" alt="Apagar">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero" />
                                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3" />
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                                <span class="btn btn-default btn-icon btn-sm mr-2" data-inbox="read" data-toggle="tooltip" title="Marcar como Lida">
                                    <span class="svg-icon svg-icon-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M15.9956071,6 L9,6 C7.34314575,6 6,7.34314575 6,9 L6,15.9956071 C4.70185442,15.9316381 4,15.1706419 4,13.8181818 L4,6.18181818 C4,4.76751186 4.76751186,4 6.18181818,4 L13.8181818,4 C15.1706419,4 15.9316381,4.70185442 15.9956071,6 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                <path d="M10.1818182,8 L17.8181818,8 C19.2324881,8 20,8.76751186 20,10.1818182 L20,17.8181818 C20,19.2324881 19.2324881,20 17.8181818,20 L10.1818182,20 C8.76751186,20 8,19.2324881 8,17.8181818 L8,10.1818182 C8,8.76751186 8.76751186,8 10.1818182,8 Z" fill="#000000" />
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xxl-4 order-2 order-xxl-3 d-flex align-items-center justify-content-sm-end text-right my-2">
                            <div class="d-flex align-items-center mr-2">
                                <span class="text-muted font-weight-bold mr-2" id="total"></span>
                            </div>
                            <span class="btn btn-default btn-icon btn-sm mr-2 d-none" id="before" data-page="1" data-toggle="tooltip" title="Página anterior">
                                <i class="ki ki-bold-arrow-back icon-sm"></i>
                            </span>
                            <span class="btn btn-default btn-icon btn-sm mr-2 d-none" id="next" data-page="1" data-toggle="tooltip" title="Próxima página">
                                <i class="ki ki-bold-arrow-next icon-sm"></i>
                            </span>
                        </div>
                    </div>
                    <div class="card-body table-responsive px-0">
                        <div class="list list-hover min-w-500px" data-inbox="list" id="list">
                            <!--
                            <div class="d-flex align-items-start list-item card-spacer-x py-3" data-inbox="message">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center mr-3" data-inbox="actions" style="height: 35px">
                                        <label class="checkbox checkbox-inline checkbox-primary flex-shrink-0 mr-3">
                                            <input type="checkbox" />
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="flex-grow-1 mt-2 mr-2" data-toggle="view">
                                    <div>
                                        <span class="font-weight-bolder font-size-lg mr-2">
                                            Digital PPV Customer Confirmation - Mensagem:
                                        </span><br/>
                                        <span class="text-muted">
                                            Thank you for ordering UFC 240 Holloway vs Edgar Alternate camera angles...
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <span class="label label-light-primary font-weight-bold label-inline mr-1">inbox</span>
                                        <span class="label label-light-danger font-weight-bold label-inline">task</span>
                                    </div>
                                </div>
                                <div class="mt-2 mr-3 w-100px text-right font-weight-bolder text-muted" data-toggle="view">
                                    8:30 PM
                                </div>
                            </div>
                            -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex-row-fluid d-none" id="kt_inbox_view">
                <div class="card card-custom card-stretch">
                    <div class="card-header align-items-center flex-wrap justify-content-between py-5 h-auto">
                        <div class="d-flex align-items-center my-2">
                            <button class="btn btn-clean btn-icon btn-sm mr-6" data-inbox="back">
                                <i class="flaticon2-left-arrow-1"></i>
                            </button>
                            <span class="btn btn-default btn-icon btn-sm mr-2" data-inbox="delete" data-toggle="tooltip" title="Deletar">
                                <span class="svg-icon svg-icon-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero" />
                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3" />
                                        </g>
                                    </svg>
                                </span>
                            </span>
                            <span class="btn btn-default btn-icon btn-sm mr-2" data-inbox="notRead" data-id="" data-toggle="tooltip" title="Marcar Como Não Lida">
                                <span class="svg-icon svg-icon-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path d="M15.9956071,6 L9,6 C7.34314575,6 6,7.34314575 6,9 L6,15.9956071 C4.70185442,15.9316381 4,15.1706419 4,13.8181818 L4,6.18181818 C4,4.76751186 4.76751186,4 6.18181818,4 L13.8181818,4 C15.1706419,4 15.9316381,4.70185442 15.9956071,6 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                            <path d="M10.1818182,8 L17.8181818,8 C19.2324881,8 20,8.76751186 20,10.1818182 L20,17.8181818 C20,19.2324881 19.2324881,20 17.8181818,20 L10.1818182,20 C8.76751186,20 8,19.2324881 8,17.8181818 L8,10.1818182 C8,8.76751186 8.76751186,8 10.1818182,8 Z" fill="#000000" />
                                        </g>
                                    </svg>
                                </span>
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-end text-right my-2">
                            <span class="text-muted font-weight-bold mr-4" id="received">
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="d-flex align-items-center justify-content-between flex-wrap card-spacer-x py-5">
                            <div class="d-flex align-items-center mr-2 py-2">
                                <div class="font-weight-bold font-size-h3 mr-3" id="title">
                                    Trip Reminder. Thank you for flying with us!
                                </div>
                            </div>
                        </div>
                        <div class="card-spacer-x py-3 toggle-off-item">
                            <p id="message"></p>
                            <p id="description"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    var KTAppInbox = function () {
        var _listEl;
        var _viewEl;
        var _resultByPage = <?php echo $table->getResultByPage() ?>;
        return {
            init: function () {
                _listEl = KTUtil.getById('kt_inbox_list');
                _viewEl = KTUtil.getById('kt_inbox_view');
                _before = KTUtil.getById('before');
                _next = KTUtil.getById('next');
                _refresh = KTUtil.getById('refresh');
                KTAppInbox.initList();
                KTAppInbox.initView();
            },
            
            deleteNotifications: function(ids) {
                try {
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url('ajax/submitFormFunction') ?>',
                        data: {
                            _action: "form",
                            _lc: "DeleteNotifications",
                            _ids: ids
                        }
                    }).done(function (result) {
                        result = $.parseJSON(result);
                        if (result != null && result.status != null && result.status != undefined) {
                            if (result.status == true || result.status == 'true') {
                                KTAppInbox.refreshList(1);
                            } else {
                                Swal.fire({
                                    text: result.error.message,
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
                    });
                } catch (e) {
                    console.error(e);
                    KTApp.unblockPage();
                    Swal.fire({
                        html: "Ocorreu um erro no sistema.<br/> Entre em contato com o suporte",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "OK, entendi!",
                        customClass: {
                            confirmButton: "btn font-weight-bold btn-light-primary"
                        }
                    });
                }
            },

            refreshList: function (page) {
                var loading = new KTDialog({
                    'type': 'loader',
                    'placement': 'top center',
                    'message': 'Carregando ...'
                });
                loading.show();
                $('#list').html('');
                $.ajax({
                    type: "POST",
                    url: '<?php echo base_url('ajax/list') ?>',
                    data: {
                        _lc: "Notification",
                        query: "",
                        pagination: {
                            page: page
                        }
                    }
                }).done(function (result) {
                    try {
                        result = $.parseJSON(result);
                        if (result != null) {
                            $.each(result.data, function (i, notification) {
                                var html = '';
                                html += '<div class="d-flex align-items-start list-item card-spacer-x py-3" data-id="'+notification.id+'" data-inbox="message">';
                                    html += '<div class="d-flex align-items-center">';
                                        html += '<div class="d-flex align-items-center mr-3" data-inbox="actions" style="height: 35px">';
                                            html += '<label class="checkbox checkbox-inline checkbox-primary flex-shrink-0 mr-3">';
                                                html += '<input name="_ids" value="'+notification.id+'" type="checkbox" />';
                                                html += '<span></span>';
                                            html += '</label>';
                                        html += '</div>';
                                    html += '</div>';
                                    html += '<div class="flex-grow-1 mt-2 mr-2" data-toggle="view">';
                                        html += '<div>';
                                            html += '<span class="font-weight-bolder font-size-lg mr-2">';
                                                html += notification.title;
                                            html += '</span><br/>';
                                            html += '<span class="text-muted">';
                                                html += notification.message;
                                            html += '</span>';
                                        html += '</div>';
                                    html += '</div>';
                                    if (notification.viewed) {
                                        html += '<div class="mt-2 mr-3 font-weight-normal w-200px text-right text-muted" data-toggle="view">';
                                    } else {
                                        html += '<div class="mt-2 mr-3 font-weight-bolder w-200px text-right" data-toggle="view">';
                                    }
                                        html += notification.sentDate;
                                    html += '</div>';
                                html += '</div>';
                                $('#list').append(html);
                            });
                            if (page != 1) {
                                KTUtil.removeClass(_before, 'd-none');
                                $(_before).attr("data-page", parseInt(parseInt(page) - parseInt(1)));
                            } else {
                                KTUtil.addClass(_before, 'd-none');
                            }
                            if (page != result.meta.pages) {
                                KTUtil.removeClass(_next, 'd-none');
                                $(_next).attr("data-page", parseInt(parseInt(page) + parseInt(1)));
                            } else {
                                KTUtil.addClass(_next, 'd-none');
                            }
                            $(_refresh).attr("data-page", parseInt(page));
                            
                            if (page == 1) {
                                if (result.meta.total > _resultByPage) {
                                    $('#total').html('1 - ' + _resultByPage + ' de ' + result.meta.total);
                                } else {
                                    $('#total').html('1 - ' + result.meta.total + ' de ' + result.meta.total);
                                }
                            } else {
                                totalPage = parseInt(_resultByPage * page);
                                if (totalPage > result.meta.total) {
                                    totalPage = result.meta.total;
                                }
                                $('#total').html(parseInt(_resultByPage * (page - 1)) + ' - '+totalPage+' de ' + result.meta.total);
                            }
                            loading.hide();
                        } else {
                            loading.hide();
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
                    } catch (e) {
                        console.error(e);
                        loading.hide();
                        Swal.fire({
                            html: "Ocorreu um erro no sistema.<br/> Entre em contato com o suporte",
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
            },

            initList: function () {
                KTAppInbox.refreshList(1);
                
                KTUtil.on(_listEl, '[data-inbox="refresh"]', 'click', function (e) {
                    var page = KTUtil.attr(this, 'data-page');
                    KTAppInbox.refreshList(page);
                });
                
                KTUtil.on(_listEl, '[data-inbox="apagar"]', 'click', function (e) {
                    var ids = [];
                    $("input:checkbox[name=_ids]:checked").each(function(i, el){
                        ids.push($(this).val());
                    });
                    
                    if (ids.length > 0) {
                        var text = "Deseja realmente APAGAR essa Notificação?";
                        if (ids.length >= 2) {
                            text = "Deseja realmente APAGAR essas Notificações?";
                        }
                        Swal.fire({
                            title: "Você tem certeza?",
                            html: text,
                            icon: "error",
                            showCancelButton: true,
                            confirmButtonText: "Sim, Apagar!",
                            cancelButtonText: "Cancelar"
                        }).then(function (result) {
                            if (result.value) {
                                KTAppInbox.apagarNotificacoes(ids);
                            }
                        });
                    } else {
                        Swal.fire({
                            html: "Você precisa selecionar as Notificações para prosseguir com a exclusão!",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "OK, entendi!",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light-warning"
                            }
                        });
                    }
                });
                KTUtil.on(_listEl, '[data-inbox="lida"]', 'click', function (e) {
                    var ids = [];
                    $("input:checkbox[name=_ids]:checked").each(function(i, el){
                        ids.push($(this).val());
                    });
                    if (ids.length > 0) {
                        $("input:checkbox[name=_ids]:checked").each(function(i, el){
                            var id = $(this).val();
                            $.ajax({
                                type: "POST",
                                url: '<?php echo base_url('ajax/submitFormFunction') ?>',
                                data: {
                                    _action: "form",
                                    _lc: "Visualizanotification",
                                    id: $(this).val()
                                }
                            }).done(function (result) {
                                result = $.parseJSON(result);
                                if (result != null && result.status != null && result.status != undefined) {
                                    if (result.status == true || result.status == 'true') {
                                        $('[data-id="'+id+'"] .checkbox-inline').click();
                                        $('[data-id="'+id+'"] .w-200px').removeClass("font-weight-bolder font-weight-normal text-muted").addClass("font-weight-normal text-muted");
                                    }
                                } 
                            });
                        });
                    } else {
                        Swal.fire({
                            html: "Você precisa selecionar as Notificações para prosseguir com a ação!",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "OK, entendi!",
                            customClass: {
                                confirmButton: "btn font-weight-bold btn-light-warning"
                            }
                        });
                    }
                });
                
                KTUtil.on(_listEl, '[id="before"]', 'click', function (e) {
                    var page = KTUtil.attr(this, 'data-page');
                    KTAppInbox.refreshList(page);
                });
                
                KTUtil.on(_listEl, '[id="next"]', 'click', function (e) {
                    var page = KTUtil.attr(this, 'data-page');
                    KTAppInbox.refreshList(page);
                });

                KTUtil.on(_listEl, '[data-inbox="message"]', 'click', function (e) {
                    var actionsEl = KTUtil.find(this, '[data-inbox="actions"]');
                    if (e.target === actionsEl || (actionsEl && actionsEl.contains(e.target) === true)) {
                        return false;
                    }
                    var loading = new KTDialog({
                        'type': 'loader',
                        'placement': 'top center',
                        'message': 'Carregando ...'
                    });
                    loading.show();
                    $("#title").html();
                    $("#message").html();
                    $("#description").html();
                    var id = KTUtil.attr(this, 'data-id');
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url('ajax/remoteSelect') ?>',
                        data: {
                            _action: "get_notifications",
                            _id: id
                        }
                    }).done(function (result) {
                        try {
                            result = $.parseJSON(result);
                            if (result != null && result.status != null && result.status != undefined) {
                                if (result.status == true || result.status == 'true') {
                                    $('[data-id="'+id+'"] .w-200px').removeClass("font-weight-bolder font-weight-normal text-muted").addClass("font-weight-normal text-muted");
                                    
                                    var notification = result.notification;
                                    $("#titulo").html(notification.title);
                                    $("#mensagem").html(notification.message);
                                    $('[data-inbox="notRead"]').attr("data-id", notification.id);
                                    $('[data-inbox="delete"]').attr("data-id", notification.id);
                                    
                                    var html = '';
                                    html+= 'Recebida: ' + notification.dtEnvio;
                                        html+= '<strong id="lida"><br/>';
                                            html+= 'Visualizada: ' + notification.viewedDate;
                                        html+= '</strong>';
                                    $("#recebida").html(html);
                                    loading.hide();
                                    KTUtil.addClass(_viewEl, 'd-block');
                                    KTUtil.removeClass(_viewEl, 'd-none');
                                    KTUtil.addClass(_listEl, 'd-none');
                                    KTUtil.removeClass(_listEl, 'd-block');
                                }
                            }
                        } catch (e) {
                            console.error(e);
                            loading.hide();
                            Swal.fire({
                                html: "Ocorreu um erro no sistema.<br/> Entre em contato com o suporte",
                                icon: "error",
                                buttonsStyling: !1,
                                confirmButtonText: "OK, entendi!",
                                customClass: {
                                    confirmButton: "btn font-weight-bold btn-light-primary"
                                }
                            });
                        } 
                    }).fail(function (jqXHR, textStatus, msg) {
                        loading.hide();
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
                KTUtil.on(_listEl, '[data-inbox="group-select"] input', 'click', function () {
                    var messages = KTUtil.findAll(_listEl, '[data-inbox="message"]');

                    for (var i = 0, j = messages.length; i < j; i++) {
                        var message = messages[i];
                        var checkbox = KTUtil.find(message, '.checkbox input');
                        checkbox.checked = this.checked;

                        if (this.checked) {
                            KTUtil.addClass(message, 'active');
                        } else {
                            KTUtil.removeClass(message, 'active');
                        }
                    }
                });
                KTUtil.on(_listEl, '[data-inbox="message"] [data-inbox="actions"] .checkbox input', 'click', function () {
                    var item = this.closest('[data-inbox="message"]');

                    if (item && this.checked) {
                        KTUtil.addClass(item, 'active');
                    } else {
                        KTUtil.removeClass(item, 'active');
                    }
                });
            },

            initView: function () {
                KTUtil.on(_viewEl, '[data-inbox="back"]', 'click', function () {
                    var loading = new KTDialog({
                        'type': 'loader',
                        'placement': 'top center',
                        'message': 'Carregando ...'
                    });
                    loading.show();

                    setTimeout(function () {
                        loading.hide();
                        KTUtil.addClass(_listEl, 'd-block');
                        KTUtil.removeClass(_listEl, 'd-none');
                        KTUtil.addClass(_viewEl, 'd-none');
                        KTUtil.removeClass(_viewEl, 'd-block');
                    }, 700);
                });
                
                KTUtil.on(_viewEl, '[data-inbox="naoLida"]', 'click', function () {
                    var loading = new KTDialog({
                        'type': 'loader',
                        'placement': 'top center',
                        'message': 'Carregando ...'
                    });
                    loading.show();
                    var id = KTUtil.attr(this, 'data-id');
                    
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url('ajax/submitFormFunction') ?>',
                        data: {
                            _action: "form",
                            _lc: "NotificationNotRead",
                            id: id
                        }
                    }).done(function (result) {
                        result = $.parseJSON(result);
                        if (result != null && result.status != null && result.status != undefined) {
                            if (result.status == true || result.status == 'true') {
                                $("#lida").hide(150);
                                $('[data-id="'+id+'"] .w-200px').removeClass("font-weight-bolder font-weight-normal text-muted").addClass("font-weight-bolder");
                            }
                        } 
                    });                    
                    loading.hide();
                });
                
                KTUtil.on(_viewEl, '[data-inbox="deletar"]', 'click', function () {
                    var loading = new KTDialog({
                        'type': 'loader',
                        'placement': 'top center',
                        'message': 'Carregando ...'
                    });
                    loading.show();
                    var id = KTUtil.attr(this, 'data-id');
                    var ids = [];
                    ids.push(id);

                    Swal.fire({
                        title: "Você tem certeza?",
                        html: "Deseja realmente APAGAR essa Notificação?",
                        icon: "error",
                        showCancelButton: true,
                        confirmButtonText: "Sim, Apagar!",
                        cancelButtonText: "Cancelar"
                    }).then(function (result) {
                        if (result.value) {
                            KTAppInbox.apagarNotificacoes(ids);
                            KTAppInbox.refreshList(1);
                            
                            loading.hide();
                            KTUtil.addClass(_listEl, 'd-block');
                            KTUtil.removeClass(_listEl, 'd-none');
                            KTUtil.addClass(_viewEl, 'd-none');
                            KTUtil.removeClass(_viewEl, 'd-block');
                        }
                    });
                });
                

                

                
                KTUtil.on(_viewEl, '[data-inbox="continuar"]', 'click', function () {
                    var notificationId = KTUtil.attr(this, 'data-id');
                    var atendimentoId = KTUtil.attr(this, 'data-atendimento');
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url('ajax/submitFormFunction') ?>',
                        data: {
                            _action: "form",
                            _lc: "AceitarAtendimentoConsultor",
                            notificationId: notificationId
                        }
                    }).done(function (result) {
                        KTApp.unblockPage();
                        try {
                            result = $.parseJSON(result);
                            if (result != null && result.status != null && result.status != undefined) {
                                if (result.status == true || result.status == 'true') {
                                    if (result.aceite == true || result.aceite == 'true') {
                                        Swal.fire({
                                            title: "Perfeito!",
                                            text: "Você será redirecionado para a tela de atendimento. ",
                                            icon: "success",
                                            buttonsStyling: !1,
                                            confirmButtonText: "OK!",
                                            customClass: {
                                                confirmButton: "btn font-weight-bold btn-light-primary"
                                            }
                                        }).then(function (result) {
                                            $(location).attr('href', '<?php echo base_url('admin/Atendimento/Form/') ?>'+atendimentoId);
                                        });
                                    } else {
                                        Swal.fire({
                                            title: "Hmm!",
                                            text: "Parece que este atendimento já esta sendo realizado por outro Médico Consultor, ele foi mais rápido que você para aceitar o atendimento!",
                                            icon: "error",
                                            buttonsStyling: !1,
                                            confirmButtonText: "OK, entendi!",
                                            customClass: {
                                                confirmButton: "btn font-weight-bold btn-light-primary"
                                            }
                                        }).then(function (result) {
                                            location.reload();
                                        });
                                    }
                                } else {
                                    Swal.fire({
                                        text: result.error.message,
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
                        } catch (e) {
                            KTApp.unblockPage();
                            Swal.fire({
                                html: "Ocorreu um erro no sistema.<br/> Entre em contato com o suporte",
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
            }
        };
    }();
    jQuery(document).ready(function () {
        KTAppInbox.init();
    });
</script>