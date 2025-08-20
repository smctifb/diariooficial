$(document).ready(function() {
    
    var formUser = $('#formUser');
    formUser.validate({
        errorElement: 'span',
        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        rules: {
            password: {
                required: true,
                minlength: 6,
            },
            confirmPassword: {
                required: true,
                minlength: 6,
                equalTo: "#password"
            },
            email:{
                required : true,
                uniqueUserEmail : true,
                email : true,
                
            },
            confirmEmail:{
                required : true,
                equalTo: "#email"
            }
        },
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
                url: $(form).attr('action'), 
                type: 'POST',
                data: $(form).serialize(), 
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

    $('input', formUser).change(function () {
        formUser.validate().element($(this));
    });

    $('input', formUser).on('input', function () {
        formUser.validate().element($(this));
    });

    $('select', formUser).on('change', function () {
        formUser.validate().element($(this));
    });

    $('input[name="enablePassEmail"]').change(function() {
        if($(this).is(':checked')) {
            $(".grid-pass").hide();
            togglePasswordRequirement(false);
        } else {
            $(".grid-pass").show();
            togglePasswordRequirement(true);
        }
    });
});

 // Função para adicionar ou remover a obrigatoriedade do campo password
function togglePasswordRequirement(isRequired) {
    if (isRequired) {
        $('input[name="password"]').rules("add", {
            required: true,
            minlength: 6
        });
        $('input[name="confirmPassword"]').rules("add", {
            required: true,
            minlength: 6,
            equalTo: "#password"
        });
    } else {
        $('input[name="password"]').rules("remove", "required minlength");
        $('input[name="confirmPassword"]').rules("remove", "required minlength");
    }
}


  





function clearSelectFieldsByClass(className) {
    var elements = $('.' + className);

    elements.each(function() {
        var element = $(this);
        element.select2("val", "");
        element.val(null).trigger('change');
        element.find('option').remove();

        // Presumindo que addOptionWithTemplate esteja disponível no seu escopo
        addOptionWithTemplate(element[0], "", "Selecione", true, true, "", "");
    });
}


