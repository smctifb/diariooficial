
$(document).ready(function() {

    colorWizardSteps();

    $('.detail-public-agency').click(function(e) {
        e.preventDefault();
        $('.public-agency-detail').fadeToggle('slow'); // Você pode ajustar a velocidade, 'slow' ou um valor em milissegundos, como 400
    });

    $(".request-action").click(function(e){
        e.preventDefault();
        var action = $(this).data("item-request-action");
        var itemRequestId = $(this).data("item-request-id");
      

        if(itemRequestId == '' && itemRequestId != undefined){
            createAlert('Lamento!','Sua solicitação ainda está pendente. Aguarde a confirmação do gestor do consórcio para, então, realizar o empenho.','warning');
        } else {
            Swal.fire({
                title: "Atenção!",
                text: "Você realmente deseja mudar o status da solicitação para: " + getStatusPt(action) + "? Isso gerará um ofício que será encaminhado "+getTextActionArp(action)+".",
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
                    if(action == 'canceled'){
                        justifyCancelRequest(itemRequestId, 'item');  
                    }else if(action == 'confirmed'){
                        const formData = new FormData();
                        formData.append('_action', "actionItemRequest");
                        formData.append('itemRequestId', itemRequestId);
                        formData.append('requestAction', 'confirmed');
                    
                        sendRequest(formData);
                    }
                } 
            });
        }
    });

});

function colorWizardSteps() {
    // Obtém os status da Request e do ItemRequest
    const requestStatus = $('.wizard-steps').data('request-status'); // Status da Request (pending/confirmed)
    const itemRequestStatus = $('.wizard-steps').data('item-request-status'); // Status do ItemRequest (confirmed/committed)

    // Verifica se o status do itemRequest é "canceled"
    if (itemRequestStatus === "canceled") {
        // Adiciona a classe 'text-danger' para todos os steps
        $('.wizard-step').each(function () {
            $(this).find('.wizard-title, .wizard-icon').addClass('text-danger');
        });
        return; // Sai do script, ignorando os outros estados
    }

    // Determina o step atual com base nos status
    let currentStep = 1; // Default: Step 1 (Pending)

    // Lógica para determinar o step atual
    if (requestStatus === "confirmed") {
        currentStep = 2; // Request foi confirmada pelo consórcio
    }
    if (itemRequestStatus === "confirmed") {
        currentStep = 3; // ItemRequest foi confirmado pelo fornecedor
    }
    if (itemRequestStatus === "committed") {
        currentStep = 4; // ItemRequest recebeu empenho do órgão público
    }
    if(itemRequestStatus === "finished") {
        currentStep = 5;
    }

    // Atualiza os steps dinamicamente
    $('.wizard-step').each(function (index) {
        const stepNumber = index + 1; // Os steps começam no índice 1

        if (stepNumber < currentStep) {
            $(this).attr('data-wizard-state', 'done'); // Passos anteriores
        } else if (stepNumber === currentStep) {
            $(this).attr('data-wizard-state', 'current'); // Passo atual
        } else {
            $(this).removeAttr('data-wizard-state'); // Passos futuros
        }
    });
}