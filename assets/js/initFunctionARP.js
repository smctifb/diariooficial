$(document).ready(function() {

    $("#form-item-ratioRide").after(templateGridSelectPublicAgency())
    loadGenericSelect2();
    delItemPriceAgreement();

    let showAlertIRP = true;
    
    if($('#userCurrentLevel').val() == "Consortium") {
        $('#form-item-consortium').remove();
    }

    if($("#activeTab").val() != "" && $("#activeTab").val() != null) {
        $("#tab_arp_0").removeClass("show");
        $("#tab_arp_0").removeClass("active");
        $("#tab_arp_0_button").removeClass("active");
        
        $(`#${$("#activeTab").val()}`).addClass("show");
        $(`#${$("#activeTab").val()}`).addClass("active");
        $(`#${$("#activeTab").val()}_button`).addClass("active");
    }

    if($("#_id").val() != "0" && $("#_id").val() != ""){

        if($('#previousProcessType').val() == "manual"){
            $('#previousProcessType').prop('disabled', true);
            $('#form-item-intentionRegisterPrice').remove();
        }else{
            $('#previousProcessType').prop('disabled', true);
            $('#intentionRegisterPrice').prop('disabled', true);
        }

        $.ajax({
            url: appBaseUrl + "ajax/remoteUtil",
            dataType: "json",
            quietMillis: 500,
            type: "POST",
            data: { _action: "getPublicAgenciesPerPriceAgreement",pagId: $("#_id").val()}
        }).done(function (result){
            if(result.status && result.items.length > 0){
                $(".msg-empty-pa").hide();
                result.items.forEach(function(obj){
                    $("#gridPublicAgency").append(templatePublicAgencyItem(obj.id, obj.name , obj.cnpj, true));
                    loadDelOptionEvent();
                })
            }
        }).fail(function (){
            createAlert('Oops!','Falha ao obter lista de órgãos públicos','error');
        });
    }

    $('#btnAddPublicAgency').on('click', function(e) {
        e.preventDefault();
        var selectedOption = $("#publicAgency").select2('data')[0];
        if (selectedOption.id !== undefined && selectedOption.id !== null && selectedOption.id !== '') {
            
            if(checkIfNotExistElement(selectedOption.id)){
                $("#gridPublicAgency").append(templatePublicAgencyItem(selectedOption.id, selectedOption.field01 , selectedOption.field02, false));
                $("#publicAgency").val(null).trigger('change');
                $(".msg-empty-pa").hide();
                loadDelOptionEvent();
            }else{
                createAlert('Oops!','Este órgão já estar selecionado','warning');
            }
        } else {
            createAlert('Oops!','Selecione primeiro um item antes de adicionar','warning');
        }
    });

    $("#addItem").click(function(e){
        e.preventDefault();
        let countNewItens = parseInt($("#countNewItens").val());
        countNewItens++;
        $("#gridItens").append(templateNewItemPriceAgreement(countNewItens));
        $("#countNewItens").val(countNewItens);
        loadFormValidation();
        loadDelEvent();
    });

    $(".quant-touch-spin").TouchSpin(
        {
        buttondown_class: 'btn btn-light-success btn-circle font-weight-bold',
        buttonup_class: 'btn btn-light-success  btn-circle font-weight-bold',
       }
    );

    $("#isIntentionRegisterPrice").change(function(){
        if(showAlertIRP){
            showAlertIRP = false;
            createAlert('Atenção','Não é possível desvincular ou vincular uma IRP após o cadastro de uma Ata.','error');   
        }
    });

    $(".nav-documents").click(function(e){
        getDocuments();
    }); 

    function loadDelOptionEvent(){
        $(".del-public-agency").click(function(e){
            e.preventDefault();
            let element = $(this);
            if(element.data("public-agency-saved")){
                var publicAgencyId = element.data("public-agency-id");
                Swal.fire({
                    title: "Atenção! Você está prestes a excluir um vinculo.",
                    text: "O vínculo entre este órgão e a ata já foi salvo anteriormente. Deseja realmente excluir?",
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
                                _action: "delRelPriceAgreementPublicAgency", 
                                priceAgreementId: $("#_id").val(), 
                                publicAgencyId: publicAgencyId
                            }
                        }).done(function (result){
                            if(result.status){
                                element.closest('.card-public-agency').remove();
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
                element.closest('.card-public-agency').remove();
                checkMsgEmpty();
            }
        })
    }

    function loadDelEvent(){
        delItemPriceAgreement();
    }

    function checkMsgEmpty(){
        if($(".card-public-agency").length == 0){
            $(".msg-empty-pa").show();
        }else{
            $(".msg-empty-pa").hide();
        }
    }

    function checkIfNotExistElement(id){
        var isChecked = true;

        if($("#gridPublicAgency").find(".card-public-agency-"+id).length > 0){
            isChecked = false;
        }
            
        return isChecked;
    }    

    function loadFormValidation(){
        const newItemFields = $(".new-item").find("input, select");
      
        newItemFields.on('change input', function () {
            formItensArp.validate().element($(this));
        });

        $(".quant-touch-spin").TouchSpin(
            {
            buttondown_class: 'btn btn-light-success btn-circle font-weight-bold',
            buttonup_class: 'btn btn-light-success  btn-circle font-weight-bold',
           }
        );

        $('.money').mask('000.000.000.000.000,00', {reverse: true});

        loadGenericSelect2();
    }

    function delItemPriceAgreement(){
        $(".del-item").click(function(e){
            e.preventDefault();
            var element = $(this);
            var itemPriceAgreementId = element.data("item-price-agreement-id");
            var itemSaved = element.data("item-saved");

            if(itemSaved == true || itemSaved == "true"){
                Swal.fire({
                    title: "Atenção!",
                    text: "Você está prestes a excluir o vínculo com o item. Deseja realmente excluir?",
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
                                _action: "delItemPriceAgreement", 
                                itemPriceAgreementId: itemPriceAgreementId,
                            }
                        }).done(function (result){
                            if(result.status){
                                element.closest(".option").remove();
                            }else{
                                createAlert('Lamento!',result.message,'error');
                            }
                            
                        }).fail(function (){
                            
                            createAlert('Lamento!','Houve uma falha ao excluir o vinculo.','error');
                        }).always(function(){
                            $.unblockUI();
                        });
                        
                    } 
                });
    
            }else{
                element.closest(".option").remove();
            }
       })
    }

    var formItensArp = $('#formItensArp');
    formItensArp.validate({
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
                data: $(form).serialize()+'&_action=setItensARP', 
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

    $('input', formItensArp).change(function () {
        formItensArp.validate().element($(this));
    });

    $('input', formItensArp).on('input', function () {
        formItensArp.validate().element($(this));
    });

    $('select', formItensArp).on('change', function () {
        formItensArp.validate().element($(this));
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

function getDocuments(){
    //createLoad('Carregando...');
    $.ajax({
        url: appBaseUrl + "ajax/remoteUtil",
        dataType: "json",
        quietMillis: 500,
        type: "POST",
        data: { _action: "getDocuments",priceAgreementId: $("#_id").val()}
    }).done(function (result){
        if(result.status){
            $("#gridDocuments").html(templateDocumentsARPs(result.documents));
            loadDelDocumentEvent();
        }else{
            createAlert('Oops!','Falha ao obter lista de documentos','error');
        }
    }).fail(function (){
        createAlert('Oops!','Falha ao obter lista de documentos','error');
    });
}

function loadDelDocumentEvent(){
    $(".remove-document").click(function(e){
        e.preventDefault(); 
        var element = $(this);
        var documentId = element.data("document-id");
        Swal.fire({
            title: "Atenção",
            text: "Você realmente deseja remover este documento?",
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
                createLoad('Excluindo...');
                $.ajax({
                    url: appBaseUrl + "ajax/remoteUtil",
                    dataType: "json",
                    quietMillis: 500,
                    type: "POST",
                    data: { 
                        _action: "delDocumentARP", 
                        priceAgreementId: $("#_id").val(), 
                        documentId: documentId
                    }
                }).done(function (result){
                    if(result.status){
                        element.closest('.document-item').remove();
                    }else{
                        createAlert('Lamento!',result.message,'error');
                    }
                    
                }).fail(function (){
                    
                    createAlert('Lamento!','Houve uma falha ao excluir o documento.','error');
                }).always(function(){
                    $.unblockUI();
                });
            }
        });
    });
}

// Função para configurar o Dropzone
var KTDropzone = function () {
   
    // Função de inicialização do Dropzone
    var initDropzone = function () {
        // Define o ID do container do Dropzone
        var id = '#kt_dropzone_4';

        // Verifica se o elemento existe antes de inicializar o Dropzone
        if (!document.querySelector(id)) {
            return; // Se o elemento não existe, interrompe a execução
        }

        // Define o template de preview do item
        var previewNode = $(id + " .dropzone-item");
        previewNode.id = "";
        var previewTemplate = previewNode.parent('.dropzone-items').html();
        previewNode.remove();

        // Inicializa o Dropzone
        var myDropzone = new Dropzone(id, { 
            url: appBaseUrl+"ajax/remoteUtil",
            parallelUploads: 20,
            previewTemplate: previewTemplate,
            maxFilesize: 10, 
            autoQueue: false, 
            previewsContainer: id + " .dropzone-items", 
            clickable: id + " .dropzone-select",
            acceptedFiles: ".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.gif", 
            init: function() { 
                this.on("sending", function(file, xhr, formData) {
                    formData.append('priceAgreementId', $("#_id").val()); 
                    formData.append('_action', 'uploadDocumentARP'); 
                });
                $(id + " .dropzone-start").remove(); 
            }
        });

        // Evento disparado ao adicionar um novo arquivo
        myDropzone.on("addedfile", function(file) {
            // Configura o botão de início para o arquivo
            file.previewElement.querySelector(id + " .dropzone-start").onclick = function() { 
                myDropzone.enqueueFile(file); 
            };
            $(document).find(id + ' .dropzone-item').css('display', '');
            $(id + " .dropzone-upload, " + id + " .dropzone-remove-all").css('display', 'inline-block');
        });

        // Atualiza a barra de progresso total
        myDropzone.on("totaluploadprogress", function(progress) {
            $(this).find(id + " .progress-bar").css('width', progress + "%");
        });

        // Evento disparado ao iniciar o envio de um arquivo
        myDropzone.on("sending", function(file) {
            // Exibe a barra de progresso total e desativa o botão de início
            $(id + " .progress-bar").css('opacity', '1');
            file.previewElement.querySelector(id + " .dropzone-start").setAttribute("disabled", "disabled");
        });

        // Esconde a barra de progresso quando o upload estiver completo
        myDropzone.on("complete", function(progress) {
            var thisProgressBar = id + " .dz-complete";
            setTimeout(function(){
                $(thisProgressBar + " .progress-bar, " + thisProgressBar + " .progress, " + thisProgressBar + " .dropzone-start").css('opacity', '0');
            }, 300);
        });

        // Configura o botão para iniciar o upload de todos os arquivos
        document.querySelector(id + " .dropzone-upload").onclick = function() {
            myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
        };

        // Configura o botão para remover todos os arquivos
        document.querySelector(id + " .dropzone-remove-all").onclick = function() {
            $(id + " .dropzone-upload, " + id + " .dropzone-remove-all").css('display', 'none');
            myDropzone.removeAllFiles(true);
        };

        myDropzone.on("queuecomplete", function() {
            getDocuments();
              // Limpa as divs de documentos para atualização
           // $("#gridDocuments").empty();

            // Oculta os botões de remoção e outros elementos, mantendo apenas o de upload
            $(".dropzone-upload").hide();
            $(".dropzone-remove-all").hide();
            myDropzone.removeAllFiles(true);

            // Opcional: redefine o estado dos botões de "start" em caso de reenvio
            $(id + " .dropzone-start").removeAttr("disabled");
        });


        // Oculta o botão de upload quando todos os arquivos são completados
        myDropzone.on("queuecomplete", function(progress){
            $(id + " .dropzone-upload").css('display', 'none');
        });

        // Oculta o botão de upload quando todos os arquivos são removidos
        myDropzone.on("removedfile", function(file){
            if(myDropzone.files.length < 1){
                $(id + " .dropzone-upload, " + id + " .dropzone-remove-all").css('display', 'none');
            }
        });
    }

    return {
        // Função pública de inicialização
        init: function() {
            initDropzone();
        }
    };
}();

// Inicializa o Dropzone ao carregar o documento
KTUtil.ready(function() {
    KTDropzone.init();
});
