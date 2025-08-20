$(document).ready(function() {
    
    //nextStep();
  
    $('#kt_wizard #nextButton').click(function() {
        nextStep();
        
    });

    if($("#userCurrentLevel").val() == 'Institution'){
        $('#type option[value="student"]').prop('disabled', true);
        $('#type option[value="student_tp2"]').prop('disabled', true);
        $('#type option[value="institution"]').prop('disabled', true);
        $('#type').trigger('change.select2'); 
    }

    eventSetAvoidImportation();
});

function nextStep(){
    var $wizard = $('#kt_wizard');
    var currentStep = $wizard.find('.wizard-step[data-wizard-state="current"]');
    var currentContent = $wizard.find('[data-wizard-type="step-content"][data-wizard-state="current"]');
    var allSteps = $wizard.find('.wizard-step[data-wizard-type="step"]');
    var allContents = $wizard.find('[data-wizard-type="step-content"]');

 
    currentStep.attr('data-wizard-state', '');
    currentContent.attr('data-wizard-state', '');

    var nextStep = currentStep.next('.wizard-step[data-wizard-type="step"]');
    var nextContent = currentContent.next('[data-wizard-type="step-content"]');

   
    if (nextStep.length === 0 || nextContent.length === 0) {
        nextStep = allSteps.first();
        nextContent = allContents.first();
    }

   
    nextStep.attr('data-wizard-state', 'current');
    nextContent.attr('data-wizard-state', 'current');
}

function getCurrentStepIndex() {
    var $wizard = $('#kt_wizard');
    var currentStep = $wizard.find('.wizard-step[data-wizard-state="current"]');
    var allSteps = $wizard.find('.wizard-step[data-wizard-type="step"]');

    // Retorna o índice do step atual + 1 para ter uma contagem começando do 1
    return allSteps.index(currentStep) + 1;
}

function templateData(columnsPreview, columns, items, type) {
    return `
    <table class="table table-hover" style="min-width: 860px;">
        <thead>
            <tr>
                ${columnsPreview.map(column => `<th scope="col">${column}</th>`).join('')}
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            ${items.map(item => {
                //const values = Object.values(item); // Pega todos os valores do item
                const values = columns.map(column => item[column]);
                let statusLabel = '';
                let classBadge = '';

            
                if(type == 'preview'){
                    const hasEmptyValue = values.some(value => value === '' || value === null || value === undefined);
                    statusLabel = hasEmptyValue ? 'Atenção' : 'Valido';
                    classBadge = hasEmptyValue ? 'label-light-danger' : 'label-light-success';
                }else{
                    statusLabel = (item['failedBy'] == null) ? 'Importado' : item['failedBy'];
                    classBadge  = (item['failedBy'] == null) ? 'label-light-success':'label-light-danger';
                }
            
                return `
                  <tr>
                    ${values.map((value, index) => {
                      const displayValue = typeof value === 'string' && value.length > 120 
                        ? value.substring(0, 120) + '...' 
                        : value;
              
                      return index === 0
                        ? `<th scope="row" style="min-width:30%">${displayValue}</th>`
                        : `<td>${displayValue}</td>`;
                    }).join('')}
                    <td>
                      <span class="label label-inline ${classBadge} font-weight-bold">
                        ${statusLabel}
                      </span>
                    </td>
                  </tr>
                `;
              }).join('')}
        </tbody>
    </table>`;
}

function templateScopeData(dataScope){

    return `<ul class="list-group mt-2 mb-4">
                <li class="list-group-item list-group-item-action flex-column align-items-start active">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">${(getCurrentStepIndex() == 2)?`Dados da Importação`:`Dados Importados`}</h5>
                    
                    </div>
                    <p class="mb-1 opacity-90 font-size-sm">${(getCurrentStepIndex() == 2)?`Verifique abaixo os dados da importação, antes de efetivar o processo.`:`Verifique abaixo os efetivamente processados.`}</p>
                </li>
                <li class="list-group-item d-flex align-items-center text-muted">

                    ${dataScope.labels.map(thisLabel => {
                       
                        return  `<span class="ml-2 label label-light-primary label-inline label-rounded">${thisLabel.label} - ${thisLabel.value}</span>`;
                    
                    }).join('')}

                </li>
              
     
                <input type="hidden" name="importationId" value="${dataScope.importationId}">
                <input type="hidden" name="_step" value="${dataScope.nextStep}">
            </ul>`
}

function eventSetAvoidImportation(){
    $('#formConfirm').on('submit', function(e) {
        e.preventDefault(); 
        var dataForm = $(this).serialize();
        var action = $(this).attr('action');
        Swal.fire({
            title: "Atenção",
            text: "Você realmente deseja importar os dados?",
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonText: "Sim, importar!",
            cancelButtonText: "Cancelar",
            customClass: {
                confirmButton: "btn font-weight-bold btn-success",
                cancelButton: "btn font-weight-bold btn-default"
            }
        }).then((result) => {
            if (result.isConfirmed) {
                createLoad('Processando...');
                $.ajax({
                    type: 'POST',
                    url: action, 
                    data: dataForm,
                    cache: false,
                    dataType: "json", 
                    success: function(response) {

                        console.log(response);
                        if(response.status){
                            $("#scope-content-resume").html(templateScopeData(response.scopeData))
                            $("#table-resume-data").html(templateData(response.scopeData.columnsPreview, response.scopeData.columns ,response.data, 'resume'));
                        }else{
                            createAlert('Oops..', response.message, 'error');
                        }
                        nextStep();
                    },
                    error: function(xhr, status, error) {
                        createAlert('Oops..', 'Algo não saiu como esperado', 'error');
                    }
                }).fail(function(){
                    createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
                }).always(function(){
                    $.unblockUI();
                });
            }
        });
    });
}
/*
function templateDataStudent(students) {
    return `
    <thead>
        <tr>
            <th scope="col">Aluno</th>
            <th scope="col">CPF</th>
            <th scope="col">Nascimento</th>
            <th scope="col">Responsável</th>
            <th scope="col">Cidade</th>
            <th scope="col">Status</th>
        </tr>
    </thead>
    <tbody>
        ${students.map(student => {
            // Verificação da cidade
            let statusLabel = 'Valido';
            let classBadge  = 'label-light-success';

            if (student.cpf_responsavel == '' || student.nome_responsavel == '') {
                statusLabel = 'Invalido';
                classBadge = 'label-light-danger';
            }

            return `
            <tr>
                <th scope="row">${student.nome}</th>
                <td>${student.cpf}</td>
                <td>${student.nascimento}</td>
                <td>${student.nome_responsavel}</td>
                <td>${student.cidade}-${student.uf}</td>
                <td>
                    <span class="label label-inline ${classBadge} font-weight-bold">
                        ${statusLabel}
                    </span>
                </td>
            </tr>`;
        }).join('')}
    </tbody>`;
}

function templateDataItems(items) {
    return `
    <thead>
        <tr>
            <th scope="col">Nome</th>
            <th scope="col">Marca</th>
            <th scope="col">ID Marca</th>
            <th scope="col">Status</th>
        </tr>
    </thead>
    <tbody>
        ${items.map(item => {
            // Verificação da cidade
            let statusLabel = 'Valido';
            let classBadge  = 'label-light-success';

            if (item.nome == '' || ( item.marca_nome == ''&& item.marca_id == '')) {
                statusLabel = 'Invalido';
                classBadge = 'label-light-danger';
            }

            return `
            <tr>
                <th scope="row">${item.nome}</th>
                <td>${item.marca_nome}</td>
                <td>${item.marca_id}</td>
                <td>
                    <span class="label label-inline ${classBadge} font-weight-bold">
                        ${statusLabel}
                    </span>
                </td>
            </tr>`;
        }).join('')}
    </tbody>`;
}

function templateDataInstitution(institutions) {
    return `
    <thead>
        <tr>
            <th scope="col">Aluno</th>
            <th scope="col">CPF</th>
            <th scope="col">Nascimento</th>
            <th scope="col">Responsável</th>
            <th scope="col">Cidade</th>
            <th scope="col">Status</th>
        </tr>
    </thead>
    <tbody>
        ${institutions.map(institution => {
            // Verificação da cidade
            let statusLabel = 'Valido';
            let classBadge  = 'label-light-success';

            if (institution.cnpj == '' || institution.nome == '') {
                statusLabel = 'Invalido';
                classBadge = 'label-light-danger';
            }

            return `
            <tr>
                <th scope="row">${institution.nome}</th>
                <td>${institution.cnpj}</td>
                <td>${institution.diretor}</td>
                <td>${institution.telefone}</td>
                <td>${institution.cidade}-${institution.uf}</td>
                <td>
                    <span class="label label-inline ${classBadge} font-weight-bold">
                        ${statusLabel}
                    </span>
                </td>
            </tr>`;
        }).join('')}
    </tbody>`;
}

function templateDataResume(values) {
    return `
    <thead>
        <tr>
            <th>Dados</th>
            <th class="text-center">Informação</th>
            <th class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
        ${values.map(value => {
            
            let statusLabel = 'Importado';
            let classBadge  = 'label-light-success';

            if (!value.status) {
                statusLabel = 'Falhou';
                classBadge = 'label-light-danger';
                
            }

            return `
            <tr> 
                <td>${value.label}</td>
                <td class="text-center">
                    ${(value.reason != null)?`<span class="label label-inline label-light-danger font-weight-bold">${value.reason}</span>`:`<span class="label label-inline label-light-success font-weight-bold">Informação processada</span>`}
                </td>
                <td class="text-center">
                    <span class="label label-inline ${classBadge} font-weight-bold">
                        ${statusLabel}
                    </span>
                </td>
            </tr>`;
        }).join('')}
    </tbody>`;
}*/



  