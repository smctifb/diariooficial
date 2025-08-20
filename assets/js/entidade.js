jQuery(document).ready(function () {
    $('#modalAddEspecialidade').on('show.bs.modal', function () {
        $(".select2-container").css("width", "100%");
    });
    $('#btnBloquearEntidade').click(function () {
        Swal.fire({
            title: "Você tem certeza?",
            text: "Deseja realmente BLOQUEAR essa Entidade!",
            icon: "error",
            showCancelButton: true,
            confirmButtonText: "Sim, Bloquear!",
            cancelButtonText: "Cancelar",
        }).then(function (result) {
            if (result.value) {
                KTApp.blockPage({state: "danger"});
                $.ajax({
                    type: "POST",
                    url: '../../../ajax/submitFormFunction',
                    data: {
                        _action: "form",
                        _lc: "BloquearEntidade",
                        entidade: $('#entidade').val(),
                    }
                }).done(function (result) {
                    KTApp.unblockPage();
                    result = $.parseJSON(result);
                    if (result != null && result.status != null && result.status != undefined) {
                        if (result.status == true || result.status == 'true') {
                            Swal.fire({
                                title: "Entidade BLOQUEADA com sucesso!",
                                text: "Aguarde a tela recarregar para prosseguir.",
                                icon: "success",
                                timer: 5000,
                                onOpen: function () {
                                    Swal.showLoading();
                                }
                            }).then(function (result) {
                                if (result.dismiss === "timer") {
                                    location.reload();
                                }
                            });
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
            }
        });
    });
    $('#btnDesbloquearEntidade').click(function () {
        Swal.fire({
            title: "Você tem certeza?",
            text: "Deseja DESBLOQUEAR essa Entidade!",
            icon: "error",
            showCancelButton: true,
            confirmButtonText: "Sim, Desbloquear!",
            cancelButtonText: "Cancelar",
        }).then(function (result) {
            if (result.value) {
                KTApp.blockPage({state: "danger"});
                $.ajax({
                    type: "POST",
                    url: '../../../ajax/submitFormFunction',
                    data: {
                        _action: "form",
                        _lc: "DesbloquearEntidade",
                        entidade: $('#entidade').val(),
                    }
                }).done(function (result) {
                    KTApp.unblockPage();
                    result = $.parseJSON(result);
                    if (result != null && result.status != null && result.status != undefined) {
                        if (result.status == true || result.status == 'true') {
                            Swal.fire({
                                title: "Entidade DESBLOQUEADA com sucesso!",
                                text: "Aguarde a tela recarregar para prosseguir.",
                                icon: "success",
                                timer: 5000,
                                onOpen: function () {
                                    Swal.showLoading();
                                }
                            }).then(function (result) {
                                if (result.dismiss === "timer") {
                                    location.reload();
                                }
                            });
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
            }
        });
    });
    $('#btnAddEspecialidade').click(function () {
        var especialidade = $('#especialidade').val();
        if (especialidade != '') {
            $('#modalAddEspecialidade').modal('hide');
            KTApp.blockPage({state: "danger"});
            $.ajax({
                type: "POST",
                url: '../../../ajax/submitFormFunction',
                data: {
                    _action: "form",
                    _lc: "EntidadeEspecialidade",
                    entidade: $('#entidade').val(),
                    especialidade: especialidade,
                }
            }).done(function (result) {
                KTApp.unblockPage();
                result = $.parseJSON(result);

                if (result != null && result.status != null && result.status != undefined) {
                    if (result.status == true || result.status == 'true') {
                        Swal.fire({
                            title: "Especialidade incluída com sucesso!",
                            text: "Aguarde a tela recarregar para prosseguir com as configurações.",
                            icon: "success",
                            timer: 5000,
                            onOpen: function () {
                                Swal.showLoading();
                            }
                        }).then(function (result) {
                            if (result.dismiss === "timer") {
                                KTApp.unblockPage();
                                location.reload();
                            }
                        });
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
        } else {
            Swal.fire({
                text: "Selecione a Especialidade!",
                icon: "error",
                buttonsStyling: !1,
                confirmButtonText: "OK, entendi!",
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-danger"
                }
            });
        }
    });
    
    $('.modalConfig').on('show.bs.modal', function (event) {
        $(".select2-container").css("width", "100%");        
    });
    
    var config = $('#formConfigFinanceiro');
    config.validate({
        errorElement: 'div',
        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        rules: {
            diaFaturamento: {
                required: true
            },
            diasVencimentoFatura: {
                required: true
            }
        },
        highlight: function (element, errorClass, validClass) {
            $(element).closest('.form-control').removeClass('is-valid').addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
        submitHandler: function (senha) {
            KTApp.blockPage({
                overlayColor: "#000000",
                state: "danger",
                message: "Processando ..."
            });
            $.ajax({
                type: "POST",
                url: '../../../ajax/submitFormFunction',
                data: $('#formConfigFinanceiro').serialize()
            }).done(function (result) {
                KTApp.unblockPage();
                try {
                    result = $.parseJSON(result);
                    if (result != null && result.status != null && result.status != undefined) {
                        if (result.status == true || result.status == 'true') {
                            Swal.fire({
                                title: "Configurações alteradas com sucesso!",
                                text: "Aguarde a tela recarregar par continuar.",
                                icon: "success",
                                timer: 5000,
                                onOpen: function () {
                                    Swal.showLoading();
                                }
                            }).then(function (result) {
                                if (result.dismiss === "timer") {
                                    location.reload();
                                }
                            });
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
        }
    });
    
    $('.btnConfigRelEntidadeEspecialidade').click(function () {
        var button = $(this);
        var id = button.data('id');
        
        var plano = $('#plano_'+id).val();
        if (plano != '') {
            var conflito = false;
            var isFluxograma = false;
            if ($('#versao_'+id).val() == 'F') {
                $('.Fluxograma_'+id+':checked').each(function(i){
                    isFluxograma = true;
                    var fluxograma = $(this);
                    var final = fluxograma.attr('final');
                    var fluxogramId = fluxograma.val();
                    $('.Fluxograma_'+id+':checked').each(function(k){
                        if (k >= i) {
                            if (fluxogramId != $(this).val()) {
                                if (parseInt($(this).attr('inicial')) <= parseInt(final)) {
                                    conflito = true;
                                }
                            }
                        }
                    });                    
                });
            }
            if ((isFluxograma && $('#versao_'+id).val() == 'F') || $('#versao_'+id).val() == 'S') {
                if ((!conflito && $('#versao_'+id).val() == 'F') || $('#versao_'+id).val() == 'S') {
                    KTApp.blockPage({
                        overlayColor: "#000000",
                        state: "danger",
                        message: "Processando ..."
                    });
                    
                    $.ajax({
                        type: "POST",
                        url: '../../../ajax/submitFormFunction',
                        data: $('#form_'+id).serialize()
                    }).done(function (result) {
                        result = $.parseJSON(result);

                        if (result != null && result.status != null && result.status != undefined) {
                            if (result.status == true || result.status == 'true') {
                                KTApp.unblockPage();
                                Swal.fire({
                                    title: "Especialidade configurada com sucesso!",
                                    text: "Aguarde a tela recarregar para prosseguir.",
                                    icon: "success",
                                    timer: 5000,
                                    onOpen: function () {
                                        Swal.showLoading();
                                    }
                                }).then(function (result) {
                                    if (result.dismiss === "timer") {
                                        KTApp.blockPage({
                                            overlayColor: "#000000",
                                            state: "danger",
                                            message: "Processando ..."
                                        });
                                        location.reload();
                                    }
                                });
                            } else {
                                KTApp.unblockPage();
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
                            KTApp.unblockPage();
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
                } else {
                    Swal.fire({
                        text: "Um ou mais FLUXOGRAMAS selecionados possuem conflito de IDADE!",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "OK, entendi!",
                        customClass: {
                            confirmButton: "btn font-weight-bold btn-light-danger"
                        }
                    });
                }
            } else {
                Swal.fire({
                    text: "Selecione ao menos um FLUXOGRAMA que será empregado na ABERTURA dos Atendimentos!",
                    icon: "error",
                    buttonsStyling: !1,
                    confirmButtonText: "OK, entendi!",
                    customClass: {
                        confirmButton: "btn font-weight-bold btn-light-danger"
                    }
                });
            }
        } else {
            Swal.fire({
                text: "Selecione o Plano!",
                icon: "error",
                buttonsStyling: !1,
                confirmButtonText: "OK, entendi!",
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-danger"
                }
            });
        }
    });
});

$('.versao').change(function () {
    var id = $(this).attr('data-id');
    if (this.value == 'F') {
        $('.div_select_fluxograma_'+id).show(150);
    } else {
        $('.div_select_fluxograma_'+id).hide(150);
    }
});