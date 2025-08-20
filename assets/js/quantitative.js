$(document).ready(function() {
    
    $(".quant-touch-spin").TouchSpin(
        {
        buttondown_class: 'btn btn-light-success btn-circle font-weight-bold',
        buttonup_class: 'btn btn-light-success  btn-circle font-weight-bold',
       }
    );

    var formQuantitative = $('#formQuantitative');
    formQuantitative.validate({
        errorElement: 'span',
        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        errorPlacement: function (error, element) {
            error.removeClass('valid-feedback');
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
            element.closest('.form-control').addClass('is-invalid');
        },
        highlight: function (element, errorClass, validClass) {
            $(element).closest('.form-control').removeClass('is-valid').addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
        submitHandler: function (form) {
            createLoad('Carregando...');
            $.ajax({
                url: appBaseUrl+"ajax/remoteUtil", 
                type: 'POST',
                data: $(form).serialize()+'&_action=setQuantitativeARP', 
                dataType: 'json',
                success: function (response) {
                    if(response.status == true){
                        createAlertFormTop(response.message);
                        setTimeout(function() {
                            location.href = response.redirect;
                        },1100);
                    }else{
                        setTimeout(function() {
                            createAlert('Lamento !',response.message, 'error');
                            location.href = response.redirect;
                        }, 2500);
                    }                     
                },
                error: function (err) {
                    createAlert('Lamento !','Algo não saiu como esperado.', 'error');
                }
            }).always(function() {
                $.unblockUI();
            });

        }
    });

    $('input', formQuantitative).change(function () {
        formQuantitative.validate().element($(this));
    });

    $('input', formQuantitative).on('input', function () {
        formQuantitative.validate().element($(this));
    });

    $('select', formQuantitative).on('change', function () {
        formQuantitative.validate().element($(this));
    });


    $(".item-remove").click(function(e){
        e.preventDefault(); 
        var element = $(this);
        Swal.fire({
            title: "Atenção",
            text: "Você realmente deseja remover este item?, ele não sera removido do banco de dados, apenas deste formulário de quantitativos.",
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonText: "Sim, Remover!",
            cancelButtonText: "Cancelar",
            customClass: {
                confirmButton: "btn font-weight-bold btn-success",
                cancelButton: "btn font-weight-bold btn-default"
            }
        }).then((result) => {
            if (result.isConfirmed) {
                element.closest('.row-item').remove();
            }
        });
    });
});