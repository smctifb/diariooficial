"use strict";
var currentForm;
var KTAppSettings = {
    "breakpoints": {
        "sm": 576,
        "md": 768,
        "lg": 992,
        "xl": 1200,
        "xxl": 1200
    },
    "colors": {
        "theme": {
            "base": {
                "white": "#ffffff",
                "primary": "#6993FF",
                "secondary": "#E5EAEE",
                "success": "#1BC5BD",
                "info": "#8950FC",
                "warning": "#FFA800",
                "danger": "#F64E60",
                "light": "#F3F6F9",
                "dark": "#212121"
            },
            "light": {
                "white": "#ffffff",
                "primary": "#E1E9FF",
                "secondary": "#ECF0F3",
                "success": "#C9F7F5",
                "info": "#EEE5FF",
                "warning": "#FFF4DE",
                "danger": "#FFE2E5",
                "light": "#F3F6F9",
                "dark": "#D6D6E0"
            },
            "inverse": {
                "white": "#ffffff",
                "primary": "#ffffff",
                "secondary": "#212121",
                "success": "#ffffff",
                "info": "#ffffff",
                "warning": "#ffffff",
                "danger": "#ffffff",
                "light": "#464E5F",
                "dark": "#ffffff"
            }
        },
        "gray": {
            "gray-100": "#F3F6F9",
            "gray-200": "#ECF0F3",
            "gray-300": "#E5EAEE",
            "gray-400": "#D6D6E0",
            "gray-500": "#B5B5C3",
            "gray-600": "#80808F",
            "gray-700": "#464E5F",
            "gray-800": "#1B283F",
            "gray-900": "#212121"
        }
    },
    "font-family": "Poppins"
};

$(document).ready(function() {
    //KTLogin.init();
    $('#cpf').prop('disabled', true);
    //currentForm.removeField('cpf');

    grecaptcha.ready(function () {
        grecaptcha.execute('6LcZPwEaAAAAAKcwIk2R4gUcTtOfkmSW78dNuI9M', {action: 'login'}).then(function (token) {
            $('#recaptcha').val(token);
            $('#kt_login_singin_form_submit_button').removeAttr("disabled");
        });
    });

    
    currentForm = $('#kt_login_singin_form');
    currentForm.validate({
        errorElement: 'div',
        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        rules: {
            email:{
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6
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
            var formData = $(form).serialize();
            createLoad('Autenticando...');
            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                dataType: "json",
                data: formData,
                success: function (response) {
                    $.unblockUI();
                    if(response.status){
                        window.location.href ='admin/Init'; 
                    }else{
                        createAlert('Lamento', response.error.message, 'error');
                    }
                },
                error: function () {
                    createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
                    $.unblockUI();
                }
            });
            return false; 
        }
    });

    $("#user-type").change(function() {
        var userType = $(this).val();
       
   
        if (userType == "user") {
            $('.grid-email').show();
            $('.grid-cpf').hide();
            currentForm.removeField('cpf');
            currentForm.addField('email');
            $('#cpf').prop('disabled', true);
            $('#email').prop('disabled', false);
            
        } else {
            $('.grid-email').hide();
            $('.grid-cpf').show();
            currentForm.removeField('email');
            currentForm.addField('cpf');
            $('#cpf').prop('disabled', false);
            $('#email').prop('disabled', true);
        }
    });

    $('.toggle-password').click(function() { 
        var $input = $(this).closest('.input-group').find('.form-control');
        var $icon = $(this).find('i');
    
        if ($input.prop('type') === 'password') {
            $input.prop('type', 'text');
            $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            $input.prop('type', 'password');
            $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });
    
    
    $("#cpf").inputmask({
        mask: ['999.999.999-99'],
        keepStatic: true
    });
});

function createLoad(msg){   
    $.blockUI({ css: { 
      border: 'none', 
      adding: '15px', 
      'z-index': 1000000,
      left: ($(window).width() - 280) /2 + 'px', 
      '-webkit-border-radius': '10px', 
      '-moz-border-radius': '10px', 
      opacity: 1, 
      width: '280px',
      color: '#531956',
    }, message: '<div class="load-dialog"> <span><i class="fad fa-spinner-third fa-spin fa-2x"></i></span> <h3>'+msg+'</h3></div>'  }); 
}

function createAlert(title, msg, type){
    Swal.fire(
        title,
        msg,
        type
    )

    Swal.fire({
        title: title,
        text: msg,
        icon: type,
        customClass: {
            confirmButton: "btn font-weight-bold btn-light-primary",
            cancelButton: "btn font-weight-bold btn-default"
        }
    })
}