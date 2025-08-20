$(document).ready(function() {
    $('.btResetSearch').click(function() {
        $('#advancedSearchForm').trigger("reset");
        $('#advancedSearchForm select').each(function() {
            $(this).val(null).trigger('change');
        });
    });


    $('.date-time').datetimepicker({
        locale: 'pt',
        format: 'DD/MM/YYYY HH:mm',
        allowInputToggle: true 
    });
    
    $(".date-time").mask("00/00/0000 00:00");
});

function initListingBooking(){
    if($('#userCurrentLevel').val() == 'Institution'){
        $('#form-item-institution').remove();
        updateGenericSelectField(null, 'grade','get_grade_for_institution');
       
    }
}

function getOfficialLetter(officialLetterId, modal){
    var setOfficialLetter = null;
    var setUser = null;

    createLoad('Obtendo Officio...');
    $.ajax({
        method: "POST",
        url: appBaseUrl+"ajax/remoteUtil",
        dataType: "json",
        data: {
            _action:'getOfficialLetter',
            officialLetterId:officialLetterId
        },
        success: function (response) {
            if (response.status) {
                if(response.isDerivative){ 
                    $("#grid-time-line").html(templateTimeLineOfficialLetter(response.derivativeOfficialLetter));
                    $("#grid-officialletter-info").html(templateInformationDerivativeOfficialLetter(response.derivativeOfficialLetter));
                }else{
                    $("#grid-time-line").html(templateTimeLineOfficialLetter(response.officialLetter));
                    $("#grid-officialletter-info").html(templateInformationOfficialLetter(response.officialLetter));
                }

                setOfficialLetter = response.officialLetter;
                setUser = response.user;
                loadEventToSign();
                $(modal).modal('show');

            } else {
                $(modal).modal('hide');
                createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
            }
        }
    }).fail(function(){
        $(modal).modal('hide');
        createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
        $.unblockUI();
    }).always(function(){
        $.unblockUI();
    });


    function loadEventToSign(){
        $(".sign-document").click(function(){
            toSignOfficialLetter();
        });
    }


    function toSignOfficialLetter(){
        Swal.fire({
            title: "Assinatura de Ofício",
            text: "O oficio será assinado em nome de " + setUser.name + ", representando o órgão "+ setUser.representedAgent.name +". Deseja confirmar a assinatura?",
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            reverseButtons: true,
            confirmButtonText: "Sim, confirmar!",
            cancelButtonText: "Cancelar",
            customClass: {
                confirmButton: "btn font-weight-bold btn-primary",
                cancelButton: "btn font-weight-bold btn-default text-primary"
            }
        }).then(function (result) {
            if (result.value) {
                createLoad('Assinando Officio...')
                $.ajax({
                    method: "POST",
                    url: appBaseUrl+"ajax/remoteUtil",
                    dataType: "json",
                    data: {
                        _action:'toSign',
                        officialLetterId:officialLetterId
                    },
                    success: function (response) {
                        if (response.status) {
                            createAlert('Tudo certo !', response.message, 'success');
                      
                            setTimeout(function() {
                                window.location.href = response.location;
                            }, 1500);
                        }else{
                            createAlert('Lamento',  response.message , 'error');
                        }
                    }
                }).fail(function(){
                    $(modal).modal('hide');
                    createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
                    $.unblockUI();
                }).always(function(){
                    $.unblockUI();
                });
            } 
        });
    }
}




function templateTimeLineOfficialLetter(officialLetter){
    return `<h6 class="alert-heading text-dark-50 mb-4">Linha do Tempo</h6>
            <div class="timeline timeline-5">
                <div class="timeline-items">
                <!--begin::Item-->
                <div class="timeline-item">

                    <!--begin::Icon-->
                    <div class="timeline-media bg-light-primary">
                        <span class="svg-icon-primary svg-icon-md">
                            <i class="fad fa-file-check text-info"></i>
                        </span>
                    </div>
                    <!--end::Icon-->

                    <!--begin::Info-->
                    <div class="timeline-desc timeline-desc-light-primary">
                        <span class="font-weight-bolder text-info">Gerado em ${officialLetter.createdAt}</span>
                        <p class="font-weight-normal text-dark-50 pb-2">
                            O Oficio referente a "${officialLetter.type}" foi criado.
                        </p>
                    </div>
                    <!--end::Info-->
                </div>
                <!--end::Item-->
               

                ${(officialLetter.signedAt == null)?`
                <div class="timeline-item">
                    <div class="timeline-media bg-light-warning">
                        <span class="svg-icon-warning svg-icon-md">
                            <i class="fad fa-file-signature text-warning"></i>
                        </span>
                    </div>
                    <div class="timeline-desc timeline-desc-light-warning">
                        <span class="font-weight-bolder text-warning">Assinatura Pendente</span>
                        <p class="font-weight-normal text-dark-50 pt-1 pb-2">
                            Oficio aguardando assinatura.
                        </p>
                    </div>
                </div>`:`
                <div class="timeline-item">
                    <div class="timeline-media bg-light-success">
                        <span class="svg-icon-success svg-icon-md">
                            <i class="fad fa-file-signature text-success"></i>
                        </span>
                    </div>
                    <div class="timeline-desc timeline-desc-light">
                        <span class="font-weight-bolder text-success">${officialLetter.signedAt}</span>
                        <p class="font-weight-normal text-dark-50 pt-1">
                            Oficio assinado por
                            <div class="font-size-xs text-dark-50" style="background-color: #f7f7f7; padding: 0.6rem 0.8rem; border-radius:4px ">
                                <b>${officialLetter.signedBy.name}</b><br>
                                CPF: ${officialLetter.signedBy.cpf}<br>
                                Representando o órgão <br>
                                <b>${officialLetter.signedBy.representedAgent.name}</b><br>
                                CNPJ: ${officialLetter.signedBy.representedAgent.cnpj}
                            </div> 
                        </p>
                    </div>
                </div>`}
                
                ${(officialLetter.signedAt == null)?`
                    <div class="timeline-item">
                        <div class="timeline-media bg-light-warning">
                            <span class="svg-icon-warning svg-icon-md">
                                <i class="fad fa-envelope-open-text text-warning"></i>
                            </span>
                        </div>
                        <div class="timeline-desc timeline-desc-light-warning">
                            <span class="font-weight-bolder text-warning"> Envio Pendente</span>
                            <p class="font-weight-normal text-dark-50 pt-1 pb-2">
                                É necessário a assinatura do oficio para o envio automático.
                            </p>
                        </div>
                    </div>`:`
                    <div class="timeline-item">
                        <div class="timeline-media bg-light-success">
                            <span class="svg-icon-success svg-icon-md">
                                <i class="fad fa-inbox-out text-success"></i>
                            </span>
                        </div>
                        <div class="timeline-desc timeline-desc-light-success">
                            <span class="font-weight-bolder text-success">Enviado</span>
                            <p class="font-weight-normal text-dark-50 pt-1 pb-2">
                               O oficio foi enviado para os envolvidos.
                            </p>
                        </div>
                    </div>`}
                
            </div>
        </div>`;
}

function templateInformationDerivativeOfficialLetter(derivativeOfficialLetter){
    return `<div class="col-lg-12 col-sm-12">
                <div class="form-group">
                    <label class="font-weight-bold text-dark-50">Ofício</label>
                    <p class="form-control-detail d-inline-block text-truncate">${derivativeOfficialLetter.name}</p>
                </div>
            </div>
            <div class="col-lg-12 col-sm-12">
                <div class="form-group">
                    <label class="font-weight-bold text-dark-50">Descrição</label>
                    <p class="form-control-detail-text ">${derivativeOfficialLetter.description}</p>
                </div>
            </div>
            
            <div class="col-lg-12 col-sm-12">
                <div class="alert alert-light" role="alert">
                    <b class="text-danger">Atenção!</b> Este ofício é derivado do ofício principal, e não pode ser assinado separadamente.
                </div>
            </div>

            <div class="col-lg-12 col-sm-12">
                <div class="form-group">
                    <label class="font-weight-bold text-dark-50">Ações</label>
                    <div class="mt-0">
                        <a href="${derivativeOfficialLetter.internalLink}" target="_blank" class="btn btn-light-primary font-weight-bolder btn-sm mr-2" ><i class="fad fa-file-pdf"></i> Visualizar</a>
                    </div>
                </div>    
            </div>`;
}

function templateInformationOfficialLetter(officialLetter){
    return `<div class="col-lg-12 col-sm-12">
                <div class="form-group">
                    <label class="font-weight-bold text-dark-50">Ofício</label>
                    <p class="form-control-detail d-inline-block text-truncate">${officialLetter.name}</p>
                </div>
            </div>
            <div class="col-lg-12 col-sm-12">
                <div class="form-group">
                    <label class="font-weight-bold text-dark-50">Descrição</label>
                    <p class="form-control-detail-text ">${officialLetter.description}</p>
                </div>
            </div>
            <div class="col-lg-12 col-sm-12">
                <div class="form-group">
                    <label class="font-weight-bold text-dark-50">Ações</label>
                    <div class="mt-0">
                        <a href="${officialLetter.internalLink}" target="_blank" class="btn btn-light-primary font-weight-bolder btn-sm mr-2" ><i class="fad fa-file-pdf"></i> Visualizar</a>
                        ${(officialLetter.signedAt == null)?`<button class="btn btn-light-success font-weight-bolder btn-sm mr-2 sign-document" data-official-letter="${officialLetter.id}"><i class="fad fa-file-signature"></i> Assinar</button>`:``}
                    </div>
                </div>    
            </div>`;
}

function updateDelivery(formData){
  createLoad('Atualizando...')
  $.ajax({
      method: "POST",
      url: appBaseUrl+"ajax/remoteUtil",
      dataType: "json",
      data: formData, 
    success: function(response) {
      if (response.status) {
        $("#grid-time-line").html(templateTimeLineDelivery(response.data.delivery));
          $('#form-delivery select[name="status"]').val(response.data.delivery.status);
        if (response.data.delivery.scheduledTo) {
          $('#form-delivery input[name="scheduledTo"]').val(response.data.delivery.scheduledTo);
        }
      } else {
        $('#modal-delivery-establishment').modal('hide');
        createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
      }
    }
  }).fail(function(){
    $('#modal-delivery-establishment').modal('hide');
    createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
  }).always(function(){
    $.unblockUI();
  });
}

function templateInformationBooking(kitName, studentName, establishmentName){
   return `<div class="alert alert-light alert-shadow fade show gutter-b">
                <h6 class="alert-heading text-success font-weight-bolder">${kitName}</h6>
                <p class="mb-0 mt-0 font-size-sm">${studentName}</p>
                <p class="mb-0 mt-0 font-size-sm">${establishmentName}</p>
            </div>`
}

function templateCardNumber(cardNumber, studentName, entityName){
   
    let cardNumberFormatted = cardNumber.toString();
    cardNumberFormatted = cardNumberFormatted.replace(/(\d{4})(?=\d)/g, '$1 ');


   
    return `<div class="card-aplik-number mt-4">${cardNumberFormatted}</div>
                <div class="card-aplik-details">
                    <div>
                        <small>Titular do Cartão</small>
                        <div>${studentName}</div>
                        <small class="mt-2 d-inline-block text-truncate">${entityName}</small>
                    </div>
                    <div>
                        <small>Validade</small>
                        <div>12/26</div>
                    </div>
                </div>
                <button type="button" class="btn btn-warning rounded-circle copyCardNumber" data-card-number="${cardNumberFormatted}">
                    <i class="fad fa-copy"></i> 
                </button>`

                
 }