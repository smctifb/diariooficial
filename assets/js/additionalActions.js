

$('body').on('click', '.reenviar_email_senha', function () {
    var id = $(this).attr('id');
    Swal.fire({
        title: "Você tem certeza?",
        html: "Deseja realmente Reencaminhar o E-mail para geração da senha de acesso!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sim, Enviar!",
        cancelButtonText: "Cancelar"
    }).then(function (result) {
        if (result.value) {
            KTApp.blockPage({state: "danger"});
            $.ajax({
                type: "POST",
                url: '../../ajax/submitFormFunction',
                data: {
                    _action: "form",
                    _lc: "ReenviaEmailCriacaoSenha",
                    id: id
                }
            }).done(function (result) {
                result = $.parseJSON(result);
                if (result != null && result.status != null && result.status != undefined) {
                    KTApp.unblockPage();
                    if (result.status == true || result.status == 'true') {
                        Swal.fire({
                            title: "E-mail ENVIADO com sucesso!",
                            icon: "success"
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
        }
    });
});