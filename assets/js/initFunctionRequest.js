function initRequest(){
    var totalRequest = 0;
    var status = $("#status").val();
    var isValidGlobal = true;

    $("#btSalve").prop('disabled', true);

    if($("#_id").val() != '0'){
        $("#priceAgreement, #publicAgency").select2("enable", false);
        getItemARP($("#_id").val(),0,0);
        loadEventsActionsRequest();
        $(".committed-all").on('click', function(e){
            e.preventDefault();
            committedAll($("#_id").val());

        });
      
    }else{    
        if($("#userLevel").val() != 'PublicAgency'){ 
      
            let isClearingPublicAgency = false; 

            $("#priceAgreement").change(function () {
                console.log("teste");
                isClearingPublicAgency = true;
                $("#publicAgency").val(null).trigger('change');
                setTimeout(() => { isClearingPublicAgency = false; }, 100);
            });

            $("#publicAgency").change(async function () {
                // Verifica se o evento está sendo disparado por uma limpeza
                if (isClearingPublicAgency) {
                    return; // Não faz nada se o valor foi limpo
                }

                var priceAgreement = $("#priceAgreement").select2('data')[0];
                if (!priceAgreement) {
                    createAlert('Atenção!', 'Selecione uma Ata de Registro de Preços antes de escolher um Órgão Público.', 'warning');
                    $(this).val(null).trigger('change');
                    return;
                }

                var publicAgency = $(this).select2('data')[0];
                let isUniqueRequestOpen = await checkOpenRequest(publicAgency.id, priceAgreement.id);
                if (isUniqueRequestOpen) {
                    getItemARP(0, publicAgency.id, priceAgreement.id);
                } else {
                    createAlert('Oops!', 'Já existe uma solicitação em aberto para esta Ata e Órgão Público.', 'error');
                }
            });
        }else{
            checkSigTrigger();
            $("#priceAgreement").change(async function(){
                var priceAgreement = $(this).select2('data')[0];
                let isUniqueRequestOpen = await checkOpenRequest(0, priceAgreement.id);
                if(isUniqueRequestOpen){
                    getItemARP(0, 0, priceAgreement.id);
                }else{
                    createAlert('Oops!', 'Já existe uma solicitação em aberto para esta Ata e Órgão Publico.', 'error');
                }
            });
        }   
    }


    function committedAll(requestId){
        Swal.fire({
            title: "Atenção!",
            text: "Você realmente deseja realizar o empenho total desta solicitação? Essa ação definirá todos os itens como 'Empenhados' e, em seguida, um ofício será gerado para notificar os envolvidos.",
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            reverseButtons: true,
            confirmButtonText: "Sim, empenhar!",
            cancelButtonText: "Cancelar",
            customClass: {
                confirmButton: "btn font-weight-bold btn-primary",
                cancelButton: "btn font-weight-bold btn-default text-primary"
            }
        }).then(function (result) {
            if (result.value) {
            
                committedRequest(requestId, 0, 'all');
                
            } 
        });
    }

    
    function getItemARP(requestId, publicAgencyId, priceAgreementId){
        createLoad('Obtendo Intens...');
        $.ajax({
            url: appBaseUrl + "ajax/remoteUtil",
            dataType: "json",
            quietMillis: 500,
            type: "POST",
            data: { 
                _action: "getItemsRequestARP",
                requestId: requestId, 
                priceAgreementId: priceAgreementId,
                publicAgencyId: publicAgencyId
            }
        }).done(function (result){
            if(result.status){ 
                $(".grid-itens-request").remove();
                $("#form-body-Request .form-row").append(templateRequestARPs(result.request, result.priceAgreement, result.items));
                loadEventsTemplatesItens();
                checkMinimumQuantity();
                if((result.request.status == 'canceled') || (!result.priceAgreement.isValid) || (result.priceAgreement.status == 'I')){
                    $("#grid-request-actions").remove();
                    $(".quant-touch-spin").prop('disabled', true);    
                    $("#btSalve").prop('disabled', true);
                } 
                
                
            }else{
                createAlert('Oops!',result.message,'error');
            }
        }).fail(function (){
            createAlert('Oops!','Falha ao obter itens vinculados a ARP','error');
        }).always(function(){
            $.unblockUI();
        });
        
    }

    function loadEventsTemplatesItens(){
        
        $(".quant-touch-spin").TouchSpin(
            {
            buttondown_class: 'btn btn-light-success btn-circle font-weight-bold',
            buttonup_class: 'btn btn-light-success  btn-circle font-weight-bold',
           }
        );

        $(".quant-touch-spin").on('change', function(){
            let element = $(this);
            let itemQuant = element.val();
            let itemId = element.data("item-id");
            let itemName = element.data("item-name");
            let itemPrice = element.data("item-price");
            let limitMin = element.data("item-min");
            let limitMax = element.data("item-max");

            if((parseInt(itemQuant) > parseInt(limitMax))){
                createAlert('Atenção','No máximo '+element.data("item-max")+'un, do item: ('+itemName+'), podem ser solicitadas.','warning');
            }else{
                var total = parseInt(itemQuant) * parseFloat(itemPrice);
                $("#sub-total-"+itemId).text(total.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'}));
                totalRequest = calculateTotal();
                $("#total-request").text(totalRequest.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'}));
            }
            checkMinimumQuantity();
        });

        $(".quant-touch-spin").on('touchspin.on.max', function(){
            var element = $(this);
            createAlert('Atenção','No máximo '+element.data("item-max")+'un, do item: ('+element.data("item-name")+'), podem ser solicitadas.','warning');
        });

        $(".quant-touch-spin").on('touchspin.on.min', function(){
            checkMinimumQuantity();
        });

        $('[data-toggle="tooltip"]').tooltip();

        loadEventsActionsItemRequest();
    }

    function calculateTotal(){
        var total = 0;
        
        $('.quant-touch-spin').each(function() {
            var quantity = parseInt($(this).val());
            var itemPrice = parseFloat($(this).attr('data-item-price'));

            if (isNaN(quantity)) quantity = 0;
            if (isNaN(itemPrice)) itemPrice = 0;

            total += quantity * itemPrice;
        });
        
        return total;
    }

    function checkMinimumQuantity() {
        let enableButton = false;
        $('.quant-touch-spin').each(function() {
            if (parseFloat($(this).val()) > 0) {
                enableButton = true;
                return false; // sair do loop each
            }
        });

        $('#btSalve').prop('disabled', !enableButton);
    }

    async function checkOpenRequest(publicAgencyId, priceAgreementId) {
        const url = appBaseUrl + '/ajax/additionalValidationMethod';
        const data = {
            _action: "checkOpenRequest",
            publicAgencyId: publicAgencyId,
            priceAgreementId: priceAgreementId,
            id: $('#_id').val()
        };
    
        return new Promise((resolve, reject) => {
            $.ajax({
                type: "POST",
                cache: false,
                url: url,
                dataType: "json",
                data: data,
                success: function (retorno) {
                    if (retorno.status) {
                        resolve(retorno.unique);
                    } else {
                        createAlert('Oops!', 'Algo não saiu como esperado, recarregue a pagina e tente novamente.', 'error');
                        resolve(false);
                    }
                },
                error: function () {
                    createAlert('Oops!', 'Erro ao validar o vinculo já existente.', 'error');
                    resolve(false);
                }
            });
        });
    }

    async function checkSigTrigger() {
        var sigTrigger = localStorage.getItem('sigTrigger');
          
        if (typeof sigTrigger != 'undefined' && sigTrigger != null && sigTrigger != '') {
            sigTrigger = JSON.parse(sigTrigger);
            if(sigTrigger.objectType == 'arp'){
                $('#priceAgreement').val(sigTrigger.objectId).trigger('change');
                let isUniqueRequestOpen = await checkOpenRequest(0, sigTrigger.objectId);
                if(isUniqueRequestOpen){
                    getItemARP(0, 0, sigTrigger.objectId);
                    localStorage.removeItem('sigTrigger');
                }else{
                    createAlert('Oops!', 'Já existe uma solicitação em aberto para esta Ata e Órgão Publico.', 'error');
                }
            }
        }  
    }
    
   
}