function templateGridSelectPublicAgency(){
    return  `<div class="col-12">
                <div class="separator separator-solid my-7 border-primary"></div>
            </div>
            <div class="col-12">
                <h3 class="text-dark font-weight-bold mb-10">Órgãos Públicos</h3>
            </div>

            <div class="col-8">
                <div class="form-group" id="form-item-public-agency">
                    <label for="user-level" class="form-control-label" for="publicAgency">
                        <strong>Órgãos</strong>
                    </label>
                    <select class="form-control form-control-solid select2-link-entity public-agency" id="publicAgency" data-remote-placeholder="Busque por um órgão publico" data-remote-entity="PublicAgency" data-remote-fields="name,cnpj" name="publicAgency" >
                        <option value="">Busque por nome</option>
                    </select>
                    <span class="form-text text-muted">Selecione os órgãos públicos que fizeram parte da elaboração desta Ata.</span>
                </div> 
            </div>
            <div class="col-4">
                <div class="form-group mt-8" >
                    <button id="btnAddPublicAgency" class="btn font-weight-bolder btn-light-primary" >
                        <i class="fad fa-plus"></i>Vincular 
                    </button>
                </div> 
            </div>
            <div class="col-md-12">
                <div class="form-group mt-2 grip-public-agency" id="gridPublicAgency">
                    <div class="h4 text-dark-50 text-center mb-4 msg-empty-pa" > Sem órgãos vinculados a esta Ata.</div>
                </div>
            </div>`;
}

function templatePublicAgencyItem(id, name, cnpj, saved){
    return  `<div class="card card-custom card-stretch gutter-b card-public-agency card-public-agency-${id}">
                <div class="card-body pt-5 pb-6">
                    <div class="d-flex flex-wrap align-items-center mb-0">
                        <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 pr-3">
                            <span class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">${name}</span>
                            <span class="text-dark-50 font-weight-bold font-size-sm">CNPJ: ${cnpj} </span>
                            <input type="hidden" name="publicAgencies[]" value="${id}">
                        </div>
                
                        <div class="d-flex align-items-center py-lg-0 py-2">
                            <div class="d-flex flex-column text-right">
                                <button  class="btn btn-icon btn-light-danger btn-hover-danger btn-sm ml-2 mt-auto mb-auto del-public-agency" data-public-agency-id="${id}" data-public-agency-saved="${saved}" >
                                    <span aria-hidden="true"><i class="fad fa-trash-alt text-danger"></i></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
    
}

function templateSingleItem(id, name, description ){
    return `<tr class="row-item grid-item">
                <td class="pl-4 py-6">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-50 symbol-light mr-4">
                            <span class="symbol-label">
                            <i class="fad fa-pallet text-primary"></i>
                            </span>
                        </div>
                        <div>
                            <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-sm">${name}</a>
                            <span class="text-muted font-weight-bold d-block font-size-sm">${description}</span>
                            <input type="hidden" name="item[]" value="${id}">
                        </div>
                    </div>
                </td>
                <td class="text-right align-items-center font-weight-bolder text-center font-size-lg">
                    <button class="btn btn-sm btn-light-danger font-weight-bold mr-2 item-remove" data-item-saved="false" data-item-id="${id}"><i class="fad fa-file-times"></i> Deletar</button>
                    
                </td>
            </tr>`;
}

function templateRequestARPs(request, priceAgreement, items){
    var count = 0;
    return `
        <div class="col-12 grid-itens-request">
            <div class="separator separator-solid my-7"></div>
        </div>
        <div class="col-12 grid-itens-request">
            <h3 class="text-dark font-weight-bold mb-2">Itens vinculados</h3>
            ${templateInformationModRequest(request, priceAgreement)}
            ${(request.status == 'confirmed')?templateWarning():''}
        </div>
        ${(!priceAgreement.isValid)?templateWarningValidate(priceAgreement):''}
        <div class="col-12 grid-itens-request">
            <div class="table-responsive">
                <table class="table table-head-custom table-head-bg  table-vertical-center">
                    <thead>
                        <tr class="text-left text-uppercase">
                            <th class="min-w-250px">Item</th>
                            <th class="text-center min-w-150px">Status</th>
                            <th class="text-left min-w-180px">Quantitativos</th>
                            <th class="text-center w-250px min-w-250px">Quant. Solicitada</th>
                            <th class="text-right min-w-150px">Sub. Total</th>
                            <th class="text-center min-w-120px">Ações</th>
                            
                        </tr>
                    </thead> 
                    <tbody>
                    ${items.map(itemPriceAgreement => {
                        let disabledActions   = (itemPriceAgreement.request.status == 'canceled' || itemPriceAgreement.request.status == 'committed' || itemPriceAgreement.request.status == null) ? 'disabled' : '';
                        let disabledQuantity  = (itemPriceAgreement.request.status == 'canceled' || itemPriceAgreement.request.status == 'committed') ? 'disabled' : '';
                        let requestItemStatus = (request.status == 'pending' && (itemPriceAgreement.request.status != 'canceled' && itemPriceAgreement.request.status != null))  ? 'pendingRequest' : itemPriceAgreement.request.status;
                        let bdTr = (itemPriceAgreement.quantity.available == 0 && priceAgreement.previousProcessType == 'irp') ? 'bg-warning-tr' : (itemPriceAgreement.request.status == 'canceled') ? 'bg-danger-tr' : '';
                   
                        if(request.isValid == false || request.status == 'I'){
                            disabledActions = 'disabled';
                            disabledQuantity = 'disabled';
                        }

                        const result = `
                            <tr class="item ${bdTr}" id="grid-item-${itemPriceAgreement.id}">
                                <td class="pl-0 py-6">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-45 symbol-light ml-2 mr-4">
                                            <span class="symbol-label">
                                                ${(itemPriceAgreement.item.image != '' && itemPriceAgreement.item.image != null) ? `<img class="h-75 align-self-end" src="${itemPriceAgreement.item.image}" >` : `<i class="fad fa-pallet text-primary"></i>`}
                                            </span>
                                        </div>
                                        <div>
                                            <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-xs">${itemPriceAgreement.item.name}</a>
                                            <span class="text-muted font-weight-bold d-block font-size-xs">${itemPriceAgreement.supplier.name}</span>
                                            <span class="text-muted font-weight-bold d-block font-size-xs">${itemPriceAgreement.supplier.cnpj}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="text-muted font-weight-bold mt-2 d-block font-size-xs">Status Individual</span>
                                    ${getStatusRequestRenderHtml(requestItemStatus)}
                                </td>
                                <td class="text-left align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="mr-4">
                                            <span class="text-muted font-weight-bold mt-2 d-block font-size-xs">Inicial</span>
                                            <span class="text-primary font-weight-bolder d-block font-size-lg" >${itemPriceAgreement.quantity.initial} un.</span>
                                            <span class="text-muted font-weight-bold d-block font-size-xs">Licitado</span>
                                        </div>
                                        <div>
                                            <span class="text-muted font-weight-bold mt-2 d-block font-size-xs">Disponível</span>
                                            <span class="text-success font-weight-bolder d-block font-size-lg">${(itemPriceAgreement.request.status != 'canceled')? itemPriceAgreement.quantity.available:' - '} un.</span>
                                            <span class="text-muted font-weight-bold d-block font-size-xs">${(request.type == 'ride')?'Carona':'Adesão'} ${request.percentageLimiterIndividual}%</span>
                                        </div>
                                        
                                    </div>
                                </td>
                                <td class="text-center align-middle w-225px">
                                    <input type="text" class="form-control quant-touch-spin input-sm " value="${itemPriceAgreement.request.quantity}" 
                                        name="items[quant][${count}]"
                                        data-min="0" 
                                        data-max="${itemPriceAgreement.limit.max}" data-step="1"
                                        data-item-id="${itemPriceAgreement.id}"  
                                        data-item-name="${itemPriceAgreement.item.name}"
                                        data-item-price="${itemPriceAgreement.priceCurrent}"
                                        data-item-min="${itemPriceAgreement.limit.min}"
                                        data-item-max="${itemPriceAgreement.limit.max}" ${disabledQuantity}/>
                                    <input type="hidden" name="items[id][${count}]" value="${itemPriceAgreement.id}" />      
                                    <input type="hidden" name="items[quantPrev][${count}]" value="${itemPriceAgreement.request.quantity}" />    
                                    <input type="hidden" name="items[requestId][${count}]" value="${itemPriceAgreement.request.id}" />  
                                    <span class="text-muted font-weight-bold d-block mt-1 font-size-xs">Máximo ${(disabledQuantity!='disabled')?itemPriceAgreement.limit.max:' - '}un</span> 
                                    ${(itemPriceAgreement.quantity.available == 0 && priceAgreement.previousProcessType == 'irp') ? `<span class="text-danger font-weight-bold d-block mt-1 font-size-xs">Sem manifestação na IRP</span> ` : ``}
                                </td>
                                <td class="text-right align-middle font-weight-bolder font-size-lg">
                                    <span class="item-sub-total" id="sub-total-${itemPriceAgreement.id}">${itemPriceAgreement.priceTotalRequest}</span>
                                    <span class="text-muted font-weight-bold d-block mt-1 font-size-xs">Val. uni ${formatReal(itemPriceAgreement.priceCurrent)}</span> 
                                </td>
                                <td class="text-right align-middle font-weight-bolder font-size-lg">
                                    <button class="btn btn-light-danger btn-icon font-weight-bolder btn-sm mr-2 item-request-action" 
                                        data-item-request-action="canceled" data-item-request-id="${itemPriceAgreement.request.id}" ${disabledActions}><i class="fad fa-file-times"></i>
                                    </button>

                                    ${(itemPriceAgreement.request.status == 'committed')?
                                        `<button class="btn btn-light-primary btn-icon font-weight-bolder btn-sm mr-2 go-link"  
                                            data-go-link="${itemPriceAgreement.request.fileCommitted}"
                                            data-go-link-target="_blank" ><i class="fad fa-file-check"></i></button>`:

                                        `<button class="btn btn-light-success btn-icon font-weight-bolder btn-sm mr-2 item-request-action" 
                                            data-item-request-status="${itemPriceAgreement.request.status}"
                                            data-item-request-action="committed" 
                                            data-item-request-id="${itemPriceAgreement.request.id}" ${disabledActions}><i class="fad fa-file-invoice-dollar"></i>
                                        </button>`}
                                </td>
                            </tr>`;
                        count++;
                        return result;
                    }).join('')}
                        <tr>
                            <td colspan="4"></td>
                            <td class="font-weight-bolder font-size-h4 text-right">Total</td>
                            <td class="font-weight-bolder font-size-h4 text-right" id="total-request">${formatReal(request.totalAmountRequest)}</td>
                        </tr>
                        <tr>
                            <td colspan="6" class="border-0 text-muted text-right pt-0">Prazo para o empenho ${request.deadline}</td>
                        </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>`;
}

function templateIntentionIRPs(intention, items){
    var count = 0;
    return `
        <div class="col-12 grid-itens-intention">
            <div class="separator separator-solid my-7"></div>
        </div>
        <div class="col-12 grid-itens-intention">
            <h3 class="text-dark font-weight-bold mb-2">Itens Vinculados</h3>
            <span class="text-muted font-weight-bold d-block font-size-sm mb-2"> ${intention.name} - Nº ${intention.number}</span>
        </div>

        ${(intention.isValid)? `<div class="col-12 grid-itens-intention">
                                    <div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                                        <div class="alert-icon">
                                            <span class="svg-icon svg-icon-primary svg-icon-2x">
                                                <i class="fad fa-lightbulb-on text-primary fa-2x"></i>
                                            </span>
                                        </div>
                                        <div class="alert-text">
                                            <h5 class="alert-heading text-primary">Limite da Manifestação</h5>
                                            <p class="mb-0">É possível realizar mudanças nos quantitativos da IRP até a data limite de manifestação que é <b>${intention.dateLimit}</b> </p>
                                            <div class="border-bottom border-grey opacity-20 mb-3 mt-3 "></div>
                                            <span>
                                                <a class="btn btn-light-primary font-weight-bolder btn-sm mr-2" href="${appBaseUrl}/admin/IntentionRegisterPrice/Detail/${intention.id}" target="_blank" ><i class="fad fa-money-check-edit-alt"></i> Visualizar a IRP</a>
                                            </span>
                                        </div>
                                    </div>
                                </div>`:
                                `<div class="col-12 grid-itens-intention">
                                    <div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                                        <div class="alert-icon">
                                            <span class="svg-icon svg-icon-danger svg-icon-2x">
                                                <i class="fad fa-exclamation-circle text-danger fa-2x"></i>
                                            </span>
                                        </div>
                                        <div class="alert-text">
                                            <h5 class="alert-heading text-danger">Limite da Manifestação</h5>
                                            <p class="mb-0">O período de vigência para esta Intenção de Registros de Preços (IRP) é de <b>${intention.dateInit}</b> a <b>${intention.dateLimit}</b>, no momento não é possível realizar novas manifestação e/ou alterações.</p>
                                            <div class="border-bottom border-grey opacity-20 mb-3 mt-3 "></div>
                                            <span>
                                                <a class="btn btn-light-danger font-weight-bolder btn-sm mr-2" href="${appBaseUrl}/admin/IntentionRegisterPrice/Detail/${intention.id}" target="_blank" ><i class="fad fa-money-check-edit-alt"></i> Visualizar a IRP</a>
                                            </span>
                                        </div>
                                    </div>
                                </div>`}
       
        <div class="col-12 grid-itens-intention">
            <div class="table-responsive">
                <table class="table table-head-custom table-head-bg  table-vertical-center">
                    <thead>
                        <tr class="text-left text-uppercase">
                            <th class="min-w-250px">Item</th>
                            <th class="text-center w-250px min-w-250px">Quant. Solicitada</th>
                        </tr>
                    </thead>
                    <tbody>
                    ${items.map(itemIntentionRegisterPrice => {
                       
                        const result = `
                            <tr class="item" id="grid-item-${itemIntentionRegisterPrice.id}">
                                <td class="pl-0 py-6">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-45 symbol-light mr-4">
                                            <span class="symbol-label">
                                                ${(itemIntentionRegisterPrice.item.image != '' && itemIntentionRegisterPrice.item.image != null) ? `<img class="h-75 align-self-end" src="${itemIntentionRegisterPrice.item.image}" >` : `<i class="fad fa-pallet text-primary"></i>`}
                                            </span>
                                        </div>
                                        <div>
                                            <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-xs">${itemIntentionRegisterPrice.item.name}</a>
                                            <span class="text-muted font-weight-bold d-block font-size-xs">${itemIntentionRegisterPrice.item.description}</span>
                                        </div>
                                    </div>
                                </td>
                               
                                <td class="text-center align-middle w-225px">
                                    <input type="text" class="form-control quant-touch-spin input-sm " value="${itemIntentionRegisterPrice.itemIntention.quantity}" 
                                        name="items[quant][${count}]"
                                        data-min="0" 
                                        data-max="9999999" data-step="1" ${!intention.isValid ? 'disabled' : ''} />
                                    <input type="hidden" name="items[id][${count}]" value="${itemIntentionRegisterPrice.id}" />      
                                    <input type="hidden" name="items[quantPrev][${count}]" value="${itemIntentionRegisterPrice.itemIntention.quantity}" />    
                                    <input type="hidden" name="items[itemIntentionId][${count}]" value="${itemIntentionRegisterPrice.itemIntention.id}" />  
                                </td>
                            </tr>`;
                        count++;
                        return result;
                    }).join('')}
                        
                        
                    </tbody>
                </table>
            </div>
        </div>`;
}

function templateInformationModRequest(request, priceAgreement){
    let icon, title, text;
    switch (request.type) {
        
        case 'ride':
            icon = 'fa-cars';
            title = 'Carona';
            text = 'Sua solicitação será realizada na modalidade Carona. Nessa modalidade, o limite individual por item é de até <b>'+request.percentageLimiterIndividual+'%</b> da quantidade <b>inicial</b> licitada na Ata ou o limite restante disponível para o item, prevalecendo o menor valor.';
            break;

        case 'accession':
            icon = 'fa-handshake';
            title = 'Adesão';
            if(priceAgreement.previousProcessType == 'manual'){
                text = 'Sua solicitação será realizada na modalidade Adesão. Nesta modalidade, o limite individual por item é de até <b>'+request.percentageLimiterIndividual+'%</b> da quantidade <b>inicial</b> licitada na Ata ou o limite restante disponível para o item, prevalecendo o menor valor.';
            }else{
                text = 'Sua solicitação será realizada na modalidade de Adesão, pois houve manifestação de interesse na <b>'+priceAgreement.intentionRegisterPrice.name+'</b>. O limite individual por item será atribuído conforme a manifestação registrada na intenção.';
            }    
        break;
    }    
    return `<div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                <div class="alert-icon">
                    <span class="svg-icon svg-icon-primary svg-icon-2x">
                        <i class="fad ${icon} text-primary fa-2x"></i>
                    </span>
                </div>
                <div class="alert-text">
                    <h5 class="alert-heading text-primary">${title}</h5>
                    <p class="mb-0">${text}</p>
                </div>
            </div>`;
}

function templateWarningValidate(priceAgreement){
    return `<div class="col-12 grid-itens-intention">
                <div class="alert alert-custom bg-gray-100 gutter-b" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-danger svg-icon-2x">
                            <i class="fad fa-exclamation-circle text-danger fa-2x"></i>
                        </span>
                    </div>
                    <div class="alert-text">
                        <h5 class="alert-heading text-danger">Atenção</h5>
                        <p class="mb-0">O período de vigência para solicitações nessa Ata de Registros de Preços (ARP) é de <b>${priceAgreement.dateInit}</b> a <b>${priceAgreement.dateLimit}</b>, no momento não é possível realizar novas manifestação e/ou alterações.</p>
                    </div>
                </div>
            </div>`;
}

function templateWarning(){
    return `<div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                <div class="alert-icon">
                    <span class="svg-icon svg-icon-danger svg-icon-2x">
                        <i class="fad fa-exclamation-circle text-danger fa-2x"></i>
                    </span>
                </div>
                <div class="alert-text">
                    <h5 class="alert-heading text-danger">Atenção</h5>
                    <p class="mb-0">Qualquer alteração nos quantitativos dos itens resultará na geração de um novo ofício.</p>
                </div>
            </div>`;
}

function templateCanceled(){
    return `<div class="col-12">
                <div class="alert alert-custom bg-gray-100 gutter-b mt-4" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-danger svg-icon-2x">
                            <i class="fad fa-file-times text-danger fa-2x"></i>
                        </span>
                    </div>
                    <div class="alert-text">
                        <h5 class="alert-heading text-danger">Cancelada</h5>
                        <p class="mb-0">Esta solicitação foi cancelada pelo consorcio. para visualizar mais detalhes veja o ofício de cancelamento</p>
                    </div>
                </div>
            </div>`;
}

function templateActionsRequest(status){

    return `<div class="col-12" id="grid-request-actions">
                <div class="alert alert-custom bg-light gutter-b mt-4" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-primary svg-icon-2x">
                            <!--<i class="fad fa-exclamation-circle text-primary fa-2x"></i>-->
                            <i class="fad fa-cogs fa-2x text-primary"></i>
                        </span>
                    </div>
                    <div class="alert-text">
                        <h5 class="alert-heading text-primary">Ações</h5>
                        <p class="mb-1">O Status atual desta solicitação é <b>${getStatusRequest(status)}</b></b>
                        <p class="mb-0">Seleciona a ação que você pretende tomar em relação a esta solicitação.</p>
                        
                        <div class="border-bottom border-grey opacity-20 mb-3 mt-3 "></div>
                        <span>
                            ${(status == 'confirmed' )?`<button class="btn btn-light-success font-weight-bolder btn-sm mr-2 request-action" data-request-action="committed"><i class="fad fa-file-invoice-dollar"></i> Empenhar</button>`:``}
                            ${((status == 'pending') && ($('#userLevel').val() != 'PublicAgency'))?`<button class="btn btn-light-primary font-weight-bolder btn-sm mr-2 request-action"  data-request-action="confirmed"><i class="fad fa-file-check"></i>Confirmar</button>`:``}
                            ${(status == 'pending' || status == 'confirmed' )?`<button class="btn btn-light-danger font-weight-bolder btn-sm mr-2 request-action"  data-request-action="canceled"><i class="fad fa-file-times"></i>Cancelar</button>`:``}
                            
                        </span>
                    </div>
                </div>
            </div>`;
}

function getStatusRequest(status) {
    var statusMap = {
        "pending": '<span class="text-warning font-weight-bold"> Pendente <span class="font-weight-normal text-dark-75">, ou seja a solicitação ainda está aguardando a confirmação do gestor do consorcio.</span></span>  ',
        "confirmed": '<span class="text-primary font-weight-bold">Confirmado <span class="font-weight-normal text-dark-75">, ou seja a solicitação já foi confirmada pelo órgão gestor, e os fornecedores foram notificados, agora é necessário aguardar a confirmação de cada fornecedor, e posteriormente realizar o empenho.</span></span>',
        "committed": '<span class="text-success font-weight-bold">Empenhado</span>',
        "canceled": '<span class="text-danger font-weight-bold">Cancelado</span>',
        "finished": '<span class="text-info font-weight-bold">Finalizado</span>'
    };

    return statusMap[status] || '<span class="text-muted font-weight-bold">Desconhecido</span>';
}

function getStatusRequestRenderHtml(status) { 
    const defaultHtml = `
        <span class="text-secondary font-weight-bolder d-block font-size-xs">Sem Solicitação</span>
        <span class="text-muted font-weight-bold d-block font-size-xs cursor-pointer" data-toggle="tooltip" data-trigger="click" title="Este item ainda não foi solicitado">Saiba mais</span>
    `;
    return statusMap[status] || defaultHtml;
}

function templateDocumentsARPs(documents) {
    // Verifica se há documentos na lista
    if (!documents || documents.length === 0) {
        return `
            <div class="row bg-light rounded-lg mr-1 ml-1 pt-2 mb-12">
                <div class="text-center w-100 m-4">
                    <h5 class="text-dark-50">Não encontramos documentos anexados.</h5>
                </div>
            </div>`;
    } else {
        // Monta a lista de documentos em cards
        return `
            <div class="row bg-light rounded-lg mr-1 ml-1 pt-6 mb-12">
                <div class="w-100 ml-5 mr-5 mb-4">
                    <h5 class="text-dark-50">Documentos Vinculados</h5>
                </div>
                ${documents.map(doc => `
                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 document-item">    
                        <div class="card card-custom gutter-b card-stretch flex">
                        
                            <div class="card-body">
                                <div class="d-flex justify-content-end">

                                    <button  class="btn btn-clean btn-hover-light-danger btn-sm btn-icon remove-document" data-document-id="${doc.id}" > 
                                        <i class="fad fa-times-circle text-danger"></i>
                                    </button>
                                </div>
                                <a href="${doc.filePath}" target="_blank" class="d-flex flex-column align-items-center text-center">
                                    <i class="${doc.icon} text-primary fa-4x"></i>
                                    <span class="text-dark-75 font-weight-bold mt-4 font-size-sm">${doc.name}</span>
                                    <span class="font-weight-bold text-dark-50 font-size-sm d-inline-block text-truncate w-100">${doc.file}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                `).join('')}
            </div>`;
    }
}

function templateNewItemPriceAgreement(itemId) {
    return `
        <div class="option new-item bg-gray-100 mb-6 pb-0" id="grid-item-${itemId}">
            <div class="form-row row-item mb-3">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="form-control-label font-weight-bold text-dark-50">Item</label>
                        <select class="form-control form-control-solid form-control-sm select2-link-entity supplier-select" 
                                data-remote-placeholder="Busque por fornecedor" 
                                data-remote-entity="Item" 
                                data-remote-fields="name,id" 
                                name="items[itemId][new${itemId}]" required>
                            <option value="">Selecione...</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-control-label font-size-sm text-dark-50">Marca</label>
                        <select class="form-control form-control-solid form-control-sm select2-link-entity brand-select" 
                                data-remote-placeholder="Busque por marca" 
                                data-remote-entity="Brand" 
                                data-remote-fields="name,id" 
                                name="items[brand][new${itemId}]" required>
                            <option value="">Selecione...</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-control-label font-size-sm text-dark-50">Fornecedor</label>
                        <select class="form-control form-control-solid select2-link-entity supplier-select" 
                                data-remote-placeholder="Busque por fornecedor" 
                                data-remote-entity="Supplier" 
                                data-remote-fields="name,cnpj" 
                                name="items[supplier][new${itemId}]" required>
                            <option value="">Selecione...</option>
                        </select>
                    </div>
                </div>    

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-control-label text-dark-50">Valor Unitário</label>
                        <input name="items[amount][new${itemId}]" type="text" 
                               class="form-control money" autocomplete="off" required>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-control-label font-size-sm text-dark-50">Quantidade</label>
                        <input class="form-control quant-touch-spin" 
                               name="items[quant][new${itemId}]" 
                               data-item-id="new${itemId}" 
                               data-min="0" data-max="999999" data-step="1" 
                               type="text" value="0"
                               autocomplete="off" inputmode="numeric">
                    </div>

                    <!-- Hidden inputs -->
                    <input type="hidden" name="items[itemPriceAgreementId][new${itemId}]" value="0">
                    <input type="hidden" name="items[isNew][new${itemId}]" value="true">
                    <input type="hidden" name="itemsKey[]" value="new${itemId}">
                </div>

                <div class="col-md-2 text-right">
                    <button class="btn btn-light-danger font-weight-bold del-item mt-8" 
                        data-item-id="new${itemId}" data-item-saved="false" >
                        <i class="fad fa-file-times"></i> Remover
                    </button>
                </div>
            </div>
        </div>`;
}


const statusDescriptionsForPublicAgency = {
    "pendingRequest": "Sua solicitação foi enviada para o consórcio e está aguardando a confirmação.",
    "pending": "Seu pedido está aguardando a confirmação do fornecedor.",
    "confirmed": "O fornecedor confirmou o seu pedido. É necessário realizar o empenho.",
    "committed": "Seu pedido foi empenhado e está em processamento.",
    "canceled": "Seu pedido foi cancelado. Entre em contato com o consórcio para mais informações.",
    "finished": "Seu pedido foi finalizado com sucesso.",
};

const statusMap = {
    "pendingRequest": `
        <span class="text-warning font-weight-bolder d-block font-size-xs">Aguardando Consórcio</span>
        <span class="text-muted font-weight-bold d-block font-size-xs cursor-pointer" data-toggle="tooltip" data-trigger="click" title="${statusDescriptionsForPublicAgency["pendingRequest"]}"> Saiba mais</span>
    `,
    "pending": `
        <span class="text-warning font-weight-bolder d-block font-size-xs">Aguardando Fornecedor</span>
        <span class="text-muted font-weight-bold d-block font-size-xs cursor-pointer" data-toggle="tooltip" data-trigger="click" title="${statusDescriptionsForPublicAgency["pending"]}"> Saiba mais</span>
    `,
    "confirmed": `
        <span class="text-primary font-weight-bolder d-block font-size-xs">Fornecedor Confirmou</span>
        <span class="text-muted font-weight-bold d-block font-size-xs cursor-pointer" data-toggle="tooltip" data-trigger="click" title="${statusDescriptionsForPublicAgency["confirmed"]}">Saiba mais</span>
    `,
    "committed": `
        <span class="text-success font-weight-bolder d-block font-size-xs">Empenhado</span>
        <span class="text-muted font-weight-bold d-block font-size-xs cursor-pointer" data-toggle="tooltip" data-trigger="click" title="${statusDescriptionsForPublicAgency["committed"]}">Saiba mais</span>
    `,
    "canceled": `
        <span class="text-danger font-weight-bolder d-block font-size-xs">Cancelado</span>
        <span class="text-muted font-weight-bold d-block font-size-xs cursor-pointer" data-toggle="tooltip" data-trigger="click" title="${statusDescriptionsForPublicAgency["canceled"]}">Saiba mais</span>
    `,
    "finished": `
        <span class="text-info font-weight-bolder d-block font-size-xs">Finalizado</span>
        <span class="text-muted font-weight-bold d-block font-size-xs cursor-pointer" data-toggle="tooltip" data-trigger="click" title="${statusDescriptionsForPublicAgency["finished"]}">Saiba mais</span>
    `,
};


