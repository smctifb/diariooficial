$(document).ready(function () {
  
    $(".select2-container").css("width", "100%");
    $(".postalCode").mask("00.000-000");
    $(".phone").mask("(00) 0000-00000");
    genericValidationForm($("#formProfile"));
    validationCertificateForm();

    var formPassword = $('#formPassword');
    formPassword.validate({
        errorElement: 'span',
        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        rules: {
            currentPassword: {
                required: true,
                minlength: 6,
            },
            newPassword: {
                required: true,
                minlength: 6,
                notEqualTo: "#currentPassword"
            },
            confirmPassword: {
                required: true,
                minlength: 6,
                equalTo: "#newPassword"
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
                        createAlert('Tudo Certo', response.message, 'success');
                       
                    }else{
                        createAlert('Lamento !',response.message, 'error');
                      
                       
                    }

                    if(response.isRedirect){
                        setTimeout(function() {
                            location.href = response.redirect;
                        }, 3000);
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

    $('input', formPassword).change(function () {
        formPassword.validate().element($(this));
    });

    $('input', formPassword).on('input', function () {
        formPassword.validate().element($(this));
    });


    
    $(".city, .city2").select2({
        placeholder: "Informe a cidade",
        minimumInputLength: 4,
        ajax: {
            url: appBaseUrl+'/ajax/remoteSelect',
            dataType: "json",
            quietMillis: 500,
            type: "POST",
            data: function(term) {
                return {
                    _action: "get_relation_city",
                    q: term,
                    field: "name",
                    relation: "City",
                    returnFields: "name, name ",
                    relationField: "id",
                    state: $("#"+$(this).data('state-field')).val(),
                    origin: 'search',
                };
            },
            processResults: function(data) {

                var results = [];
                if (data.status) {
                    $.each(data.itens, function(index, item) {
                        results.push({
                            id: item.id,
                            text: item.name
                        });
                    });
                }
                return {
                    results: results
                };
            },
        },
        formatSelection: function(object) {
            return object.text
        },
    });
});


function genericValidationForm(form){
    form.validate({
        errorElement: 'span',
        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        rules: {
            name: {
                required: function (element) {
                    return ($("#_level").val() != 'Entidade')
                },
                minlength: 4,
                maxlength: 120
            },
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
                        createAlert('Tudo Certo', response.message, 'success');                 
                    }else{
                        createAlert('Lamento !',response.message, 'error');
                    }
                    if(response.isRedirect){
                        setTimeout(function() {
                            location.href = response.redirect;
                        }, 3000);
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
}



function validationCertificateForm(){
    var form = $("#formCertificate");
    form.validate({
        errorElement: 'span',
        focusInvalid: true,
        errorClass: "invalid-feedback",
        validClass: "valid-feedback",
        rules: {
            certificateFile: { required: true },
            certificatePassword: { required: true }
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
            var formInfo = $("#formCertificate");
            var formData = new FormData(formInfo[0]);
            $.ajax({
                url: $(form).attr('action'), 
                type: 'POST',
                data: formData, 
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response.status == true){
                        createAlert('Tudo Certo!', "Certificado atualizado com sucesso.", 'success');
                        setTimeout(function() {
                            location.href = appBaseUrl + "/admin/Profile/Profile";
                        }, 3000);
                    }else{
                        createAlert('Atenção !', "Não foi possível carregar o arquivo >> " + response.message, 'error');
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
}