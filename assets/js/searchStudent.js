$(document).ready(function () {
    $('#search-term-input').inputmask("999.999.999-99");

    $('.search-type-student').change(function() {
        var selectedType = $(this).val();
        var input = $('#search-term-input');
        // limpando o campo do input
        input.val('');

        // Remova a máscara atual, se houver
        input.inputmask('remove');

        // Adicione a máscara com base no valor selecionado
        if (selectedType === 'doc') {
            input.inputmask("999.999.999-99");
        } else if (selectedType === 'card') {
            input.inputmask("9999 9999 9999 9999");
        } else {
            input.inputmask("999 9999 9999 9999");
        }
    });

    $("#search-student").click(function(){
        var searchType = $('.search-type-student').val();
        var searchTerm = $('#search-term-input').val();
        var entityId = $('#_entityId').val();
        var isValid = true;
    
        
        if (!searchTerm) {
            createAlert('Atenção', 'Por favor, insira um termo de busca.', 'error');
            isValid = false;
        } else {
            
            if (searchType === 'doc') {
                var regexCpf = /^\d{3}\.\d{3}\.\d{3}-\d{2}$/;
                if (!regexCpf.test(searchTerm)) {
                    createAlert('Atenção', 'Por favor, insira um CPF válido.', 'error');
                    isValid = false;
                }
            } else if (searchType === 'card') {
                var regexCard = /^\d{4} \d{4} \d{4} \d{4}$/;
                if (!regexCard.test(searchTerm)) {
                    createAlert('Atenção', 'Por favor, insira um número de cartão válido.', 'error');
                    isValid = false;
                }
            } else if (searchType === 'card_sus'){
              
                if(searchTerm.length == 15){
                    createAlert('Atenção', 'O cartão SUS precisa ter 15 dígitos.', 'error');
                    isValid = false;
                }
            } 
        }

        console.log(isValid);
    
        if (isValid) {
            // Lógica para processar a busca
			searchStudent(searchType, searchTerm, entityId);
        }
    });

    $('#formSearchStudent').submit(function(e){
        e.preventDefault();
        let studentId = $("input[name='studentId']:checked", "#formSearchStudent").val();
        if(studentId != "" && studentId != undefined && studentId != null){
            linkingStudentInResponsible(studentId);
        }else{
            createAlert('Oops!', 'É preciso seleciona um estudante antes de continuar.', 'error');
        }
        
    });

    function searchStudent(searchType, searchTerm, entityId){
        createLoad('Buscando...');
        $.ajax({
            method: "POST",
            url: appBaseUrl+"ajax/remoteUtil",
            dataType: "json",
            data: {
                _action:'searchStudentToLink',
                searchType: searchType,
                searchTerm: searchTerm,
                entityId:  entityId,
            },
            success: function (response) {
                if (response.status) {
                    $("#result-search-student").html(templateStudent(response.student), true);
                } else {
                    createAlert('Oops..', response.message, 'error');
                }
            }
        }).fail(function(){
            createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
        }).always(function(){
            $.unblockUI();
        });
    }


    function linkingStudentInResponsible(studentId){
        createLoad('Vinculando...');
        $.ajax({
            method: "POST",
            url: appBaseUrl+"ajax/remoteUtil",
            dataType: "json",
            data: {
                _action:'linkingStudentInResponsible',
                studentId: studentId,
            },
            success: function (response) {
                if (response.status) {
                    createAlertFormTop(response.message);
                    setTimeout(()=>window.location.href = appBaseUrl+'admin/Init',1500);
                    
                } else {
                    createAlert('Oops..', response.message, 'error');
                }
            }
        }).fail(function(){
            createAlert('Lamento', 'Algo deu errado na solicitação, tente novamente mais tarde.', 'error');
        }).always(function(){
            $.unblockUI();
        });
    }
});