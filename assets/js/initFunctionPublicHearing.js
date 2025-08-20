$(function() {
    var form = $('#guestForm');
    form.validate({
        errorElement: 'div',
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
        submitHandler: function (form, event) {
            event.preventDefault();
            var formData = new FormData(form);
            var selectedCityData = $('#guestCity').select2('data');
            var cityName = selectedCityData.length > 0 ? selectedCityData[0].text : '';

            var guestObject = {
                index: parseInt($("#totalGuests").val()),
                type: formData.get('guestType'),
                name: formData.get('guestName'),
                email: formData.get('guestEmail'),
                phone: formData.get('guestPhone'),
                entityName: formData.get('guestEntityName'),
                cnpj: formData.get('guestCnpj'),
                state: formData.get('guestState'),
                city: cityName,
                cityId: formData.get('guestCity'),
                address: formData.get('guestAddress'),
                id: formData.get('guestId')
            }

            $("#gridGuests").append(createGuestTemplate(guestObject));
            $("#totalGuests").val(parseInt($("#totalGuests").val()) + 1);
            form.reset();  
            $(form).find('.is-valid').removeClass('is-valid');  
            $("#modalGuest").modal('hide');
            $('#guestCity').val(null).trigger('change');
            $('#guestState').val(null).trigger('change');
            checkMsgEmpty();
            loadDellOptionEvent();
        }
    });
    
    $('input', form).change(function () {
        form.validate().element($(this));
    });

    $('.select2', form).change(function () {
        form.validate().element($(this));
    });
    $('.date-input').change(function () {
        form.validate().element($(this));
    });

    $('input, select, textarea', form).on('blur change keyup', function () {
        form.validate().element($(this)); // Valida o campo atual
    });

    $("#btnAddGuest").on('click', function(e) {
        e.preventDefault();
        $("#modalGuest").modal('show');
    });

    $("#guestCity").select2({
        placeholder: "Informe a cidade",  
        width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
        ajax: {
            url: appBaseUrl+"/ajax/remoteUtilExternal",
            dataType: "json", 
            quietMillis: 500,
            type: "POST",
            data: function (term) {
                return {
                    _action: "getRelationCity",
                    q: term,
                    field: "name",
                    relation: "City",
                    returnFields: "name, name ",
                    relationField: "id",state: $("#guestState").val(), origin: 'search', 
                };
            },
            processResults: function (data) {
            
                var results = [];
                if (data.status) {
                    $.each(data.itens, function (index, item) {
                        results.push({id: item.id, text: item.name});
                    });
                }  
                return {results: results};
            },
        },
        formatSelection: function (object) {
            return object.text
        },
    });
 
    $('#btnAddItem').on('click', function(e) {
        e.preventDefault();
        var selectedOption = $("#item").select2('data')[0];
        if (selectedOption.id !== undefined && selectedOption.id !== null && selectedOption.id !== '') {
            if(checkIfNotExistElement(selectedOption.id)){
                $("#grid-itens").append(templateSingleItem(selectedOption.id, selectedOption.field01 , selectedOption.field02));
                $("#item").val(null).trigger('change');
                $(".msg-empty-item").hide();
                loadDellOptionEvent();
            }else{
                createAlert('Oops!','Este item já estar selecionado','warning');
            }
       } else {
          createAlert('Oops!','Selecione primeiro um item antes de adicionar','warning');
       }
    });

    checkMsgEmpty();
    loadDellOptionEvent();

    var phoneMask = {
        onKeyPress: function(phone, e, field, options) {
            var masks = ['(00) 0000-00000', '(00) 00000-0000'];
            var mask = (phone.length > 14) ? masks[1] : masks[0];
            $('.phone').mask(mask, options);
        }
    };

    $('.phone').mask('(00) 0000-00000', phoneMask);
    $(".cnpj").mask("00.000.000/0000-00");

    function createGuestTemplate(guest) {
        var guestTemplate = `
            <div class="grid-guest-option">
                <label class="option bg-gray-100 mb-4">
                    <div class="symbol symbol-50 symbol-2 by3 flex-shrink-0 mr-4 m-auto">
                        <div class="symbol-label bg-gray-200 mt-auto mb-auto mr-5">
                            <i class="fad fa-user text-primary"></i>
                        </div>
                    </div>
                    <span class="option-label">
                        <span class="option-head">
                            <span class="option-title">
                                <h6 class="text-primary">${guest.name}</h6>
                            </span>
                        </span>
                        <div class="d-flex flex-wrap my-2">
                            <!-- Email -->
                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                    <i class="fad fa-envelope-open-text"></i>
                                </span>
                                ${guest.email}
                            </div>
                            
                            <!-- Telefone -->
                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                    <i class="fad fa-phone-alt"></i>
                                </span>
                                ${guest.phone}
                            </div>                                                       
                        </div>
                        <div class="d-flex flex-wrap my-2 mt-2">
                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                    <i class="fad fa-building"></i>
                                </span>
                                ${guest.entityName} - CNPJ: ${guest.cnpj}
                            </div>
                            <div class="text-muted text-hover-primary font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">
                                <span class="svg-icon svg-icon-md svg-icon-gray-500 mr-1">
                                    <i class="fad fa-map-marker-alt"></i>
                                </span>
                                ${guest.city}/${guest.state} - ${guest.address}
                            </div>
                        </div>
                    </span>
                    <span class="option-control m-auto">
                        <button class="btn btn-icon btn-light-danger btn-hover-danger btn-sm ml-2 mt-auto mb-auto guest-remove" data-guest-saved="false" data-guest-id="${guest.id}">
                            <span aria-hidden="true"><i class="fad fa-trash-alt text-danger"></i></span>
                        </button>
                    </span>
                    
                    <input type="hidden" name="guest[id][${guest.index}]" value="${guest.id}">
                    <input type="hidden" name="guest[name][${guest.index}]" value="${guest.name}">
                    <input type="hidden" name="guest[type][${guest.index}]" value="${guest.type}">
                    <input type="hidden" name="guest[email][${guest.index}]" value="${guest.email}">
                    <input type="hidden" name="guest[phone][${guest.index}]" value="${guest.phone}">
                    <input type="hidden" name="guest[entityName][${guest.index}]" value="${guest.entityName}">
                    <input type="hidden" name="guest[cnpj][${guest.index}]" value="${guest.cnpj}">
                    <input type="hidden" name="guest[city][${guest.index}]" value="${guest.cityId}">
                    <input type="hidden" name="guest[address][${guest.index}]" value="${guest.address}">
                </label>
            </div>
        `;
    
        return guestTemplate;
    }
 
    function checkIfNotExistElement(id){
       var isChecked = true;
 
       if($("#grid-itens").find(".grid-item-"+id).length > 0){
          isChecked = false;
       }
          
       return isChecked;
    }
 
    function loadDellOptionEvent(){
       $(".guest-remove").click(function(e){
            e.preventDefault();
            let element = $(this);

            if(element.data("guest-saved")){
                var guestId = element.data("guest-id");
                var guestName = element.data("guest-name");
                Swal.fire({
                    title: "Atenção!",
                    text: "Você está prestes a excluir o convidado ("+guestName+"). Deseja realmente excluir?",
                    icon: "warning",
                    showCancelButton: true,
                    buttonsStyling: false,
                    reverseButtons: true,
                    confirmButtonText: "Sim, excluir!",
                    cancelButtonText: "Cancelar",
                    customClass: {
                        confirmButton: "btn font-weight-bold btn-danger",
                        cancelButton: "btn font-weight-bold btn-default text-primary"
                    }
                }).then(function (result) {
                    if (result.value) {
                        createLoad('Excluindo...');
                        $.ajax({
                            url: appBaseUrl + "ajax/remoteUtil",
                            dataType: "json",
                            quietMillis: 500,
                            type: "POST",
                            data: { 
                                _action: "delGuestPublicHearing", 
                                publicHearingId: $("#_id").val(), 
                                guestId: guestId
                            }
                        }).done(function (result){
                            if(result.status){
                                element.closest('.grid-guest-option').remove();
                                checkMsgEmpty();
                            }else{
                                createAlert('Lamento!',result.status,'error');
                            }
                            
                        }).fail(function (){
                            
                            createAlert('Lamento!','Houve uma falha ao excluir o vinculo.','error');
                        }).always(function(){
                            $.unblockUI();
                        });
                        
                    } 
                });
    
            }else{
                element.closest('.grid-guest-option').remove();
                checkMsgEmpty();
            }
       })
    }
 
    function checkMsgEmpty(){
        if($(".grid-guest-option").length == 0){
           $(".msg-empty-guest").show();
        }else{
           $(".msg-empty-guest").hide();
        }
    }
    
 });