$(document).ready(function () {

    var form = $('#formDefault');
    var error = $('.alert-light-danger', form);
    var success = $('.alert-light-success', form);
    var requiredFieldsCity = [{"name":"state","label":"Estado"}];
    
    function createLoad(msg) {
        $.blockUI({
            css: {
                border: 'none',
                adding: '15px',
                'z-index': 1000000,
                left: ($(window).width() - 280) / 2 + 'px',
                backgroundColor: '#FFFFFF',
                '-webkit-border-radius': '10px',
                '-moz-border-radius': '10px',
                opacity: 1,
                width: '280px',
                color: '#5e2f64'
            }, message: '<div class="load-dialog"> <span><i class="fad fa-spinner-third fa-spin fa-2x"></i></span> <h3>' + msg + '</h3></div>'
        });
    }

    function createAlert(title, msg, type) {
        Swal.fire({
                title:title,
                text:msg,
                icon:type,
                confirmButtonColor: "#0099c7",
            }
        )
    }

    function createAlertFooter(title, msg, type, footer) {
        Swal.fire({
            icon: type,
            title: title,
            text: msg,
            footer: footer,
            confirmButtonColor: "#19a48b",
        })
    }

    function createAlertFormTop(msg) {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: msg,
            showConfirmButton: false,
            timer: 3000
        })
    }

    function checkFieldsCity() {
        let fieldFailed = "";
        
        requiredFieldsCity.forEach(function(field) {
            var $elementField = $("#"+field.name);
            if (!$elementField.val()) {
                fieldFailed = field.label;
            }

            $elementField.change(function() {
                $("#city").val(null).trigger("change");
             
            });
        });
        return fieldFailed;
    }

    function checkSIGARPRegistration() {
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-primary",
                cancelButton: "btn btn-info"
            },
            buttonsStyling: false
        }); 

        swalWithBootstrapButtons.fire({
            title: 'Você já possui cadastro no SIGARP?',
            text: "Para continuar com a adesão, você deve estar cadastrado no SIGARP. Se já possuir um cadastro, basta fazer login em nossa plataforma.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fad fa-sign-in"></i> logar',
            cancelButtonText: '<i class="fad fa-user-plus"></i> cadastrar-se',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `${appBaseUrl}login`; 
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                window.location.href = `${appBaseUrl}cadastro/orgao-publico`;; 
            }
        });
    }

    form.validate({

        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        rules: {
            "contact[email]": {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6
            },
            confirmPassword: {
                required: true,
                equalTo: "#password"// Use a regra personalizada 'passwordMatch'
            },
            phone: {
                required: true,
                phoneBR: true // Usando uma regra personalizada para validar telefone no formato brasileiro
            }
        },
        messages: {
            "contact[email]": {
                required: "Por favor, insira um email",
                minlength: "Sua senha deve ter pelo menos 6 caracteres"
            },
            password: {
                required: "Por favor, insira uma senha",
                minlength: "Por favor, insira um endereço de e-mail válido."
            },
            confirmPassword: {
                required: "Por favor, confirme sua senha",
                equalTo: "As senhas não são iguais"
            },
            phone: {
                required: "Por favor, insira um número de telefone",
                phoneBR: "Por favor, insira um número de telefone válido"
            }
        },

        errorPlacement: function (error, element) {
            error.removeClass('valid-feedback');
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
            element.closest('.form-control').addClass('is-invalid');
        },
        invalidHandler: function (event, validator) {
            success.hide();
            error.show();
        },
        highlight: function (element, errorClass, validClass) {
            $(element).closest('.form-control').removeClass('is-valid').addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
        submitHandler: function (form) {
            var recaptchaResponse = grecaptcha.getResponse();

            if (recaptchaResponse.length === 0) {
                createAlert('Oops!','Resolva o desafio antes de enviar seu contato.', 'error');
                
            }else{
                createLoad('Carregando...');
                $.ajax({
                    url: $(form).attr('action'),
                    type: 'POST',
                    data: $(form).serialize(), 
                    dataType: 'json',
                    // Serializa os dados do formulário
                    success: function (response) {
                        if(response.status == true){
                            createAlert('Tudo Certo', response.message, 'success');
                            setTimeout(function() {
                              location.href = response.redirect;
                            }, 3000);
                        }else{
                            createAlert('Lamento !',response.message, 'error');
                        }
    
                    },
                    error: function (err) {
                        createAlert('Lamento !','Algo não saiu como esperado.', 'error');
                    }
                }).always(function() {
                    $.unblockUI();
                });

            }
            return false;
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

    $.validator.addMethod("password", function (value, element) {
        return this.optional(element) || /^(?=.*\d)(?=.*[A-Z])(?=.*\W).*$/i.test(value);
    }, 'A senha deve conter ao menos uma letra maiúscula, um número e um caractere especial');

    $.validator.addMethod("phoneBR", function(value, element) {
        return this.optional(element) || /^\(\d{2}\)\s\d{4,5}-\d{4}$/.test(value) || /^\(\d{2}\)\s9\s\d{4}-\d{4}$/.test(value)
    }, "Por favor, insira um número de telefone válido.");

    $.validator.addMethod("cnpj", function (value, element) {
        "use strict";

        if (this.optional(element)) {
            return true;
        }

        // Removing no number
        value = value.replace(/[^\d]+/g, "");

        // Checking value to have 14 digits only
        if (value.length !== 14) {
            return false;
        }

        // Elimina values invalidos conhecidos
        if (value === "00000000000000" ||
                value === "11111111111111" ||
                value === "22222222222222" ||
                value === "33333333333333" ||
                value === "44444444444444" ||
                value === "55555555555555" ||
                value === "66666666666666" ||
                value === "77777777777777" ||
                value === "88888888888888" ||
                value === "99999999999999") {
            return false;
        }

        // Valida DVs
        var tamanho = (value.length - 2);
        var numeros = value.substring(0, tamanho);
        var digitos = value.substring(tamanho);
        var soma = 0;
        var pos = tamanho - 7;

        for (var i = tamanho; i >= 1; i--) {
            soma += numeros.charAt(tamanho - i) * pos--;
            if (pos < 2) {
                pos = 9;
            }
        }

        var resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;

        if (resultado !== parseInt(digitos.charAt(0), 10)) {
            return false;
        }

        tamanho = tamanho + 1;
        numeros = value.substring(0, tamanho);
        soma = 0;
        pos = tamanho - 7;

        for (var il = tamanho; il >= 1; il--) {
            soma += numeros.charAt(tamanho - il) * pos--;
            if (pos < 2) {
                pos = 9;
            }
        }

        resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;

        if (resultado !== parseInt(digitos.charAt(1), 10)) {
            return false;
        }

        return true;

    }, "CNPJ Inválido");

    $.validator.addMethod("cpf", function (value, element) {
        "use strict";

        if (this.optional(element)) {
            return true;
        }

        // Removing special characters from value
        value = value.replace(/([~!@#$%^&*()_+=`{}\[\]\-|\\:;'<>,.\/? ])+/g, "");

        // Checking value to have 11 digits only
        if (value.length !== 11) {
            return false;
        }

        var sum = 0,
                firstCN, secondCN, checkResult, i;

        firstCN = parseInt(value.substring(9, 10), 10);
        secondCN = parseInt(value.substring(10, 11), 10);

        checkResult = function (sum, cn) {
            var result = (sum * 10) % 11;
            if ((result === 10) || (result === 11)) {
                result = 0;
            }
            return (result === cn);
        };

        // Checking for dump data
        if (value === "" ||
                value === "00000000000" ||
                value === "11111111111" ||
                value === "22222222222" ||
                value === "33333333333" ||
                value === "44444444444" ||
                value === "55555555555" ||
                value === "66666666666" ||
                value === "77777777777" ||
                value === "88888888888" ||
                value === "99999999999"
                ) {
            return false;
        }

        // Step 1 - using first Check Number:
        for (i = 1; i <= 9; i++) {
            sum = sum + parseInt(value.substring(i - 1, i), 10) * (11 - i);
        }

        // If first Check Number (CN) is valid, move to Step 2 - using second Check Number:
        if (checkResult(sum, firstCN)) {
            sum = 0;
            for (i = 1; i <= 10; i++) {
                sum = sum + parseInt(value.substring(i - 1, i), 10) * (12 - i);
            }
            return checkResult(sum, secondCN);
        }
        return false;

    }, "CPF Inválido");

    $('input', form).change(function () {
        form.validate().element($(this));
    });

    $('input', form).on('input', function () {
        form.validate().element($(this));
    });
    
    $('.re-scroll').on("click", function(e) {
        e.preventDefault();
        var dest = $(this).attr("href");
        var anchor  = dest.split('#')[1]; 
      
        $("html, body").animate({
          'scrollTop':   $('#' + anchor ).offset().top - 120
        }, 2000);
    }); 

    $('.select2').each(function () {
        $(this).select2({
            theme: 'bootstrap4',
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: Boolean($(this).data('allow-clear')),
            closeOnSelect: !$(this).attr('multiple'),
        });
    });

    

});