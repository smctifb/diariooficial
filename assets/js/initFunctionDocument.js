$(document).ready(function() {
    $("#department").html("");
    var actualStatus = $("#status").val();
    if(($("#_userLevel").val() == "Administrator" && (actualStatus == "AH" || actualStatus == "AP")) || actualStatus == "RJ" || actualStatus == "RN" || actualStatus == "CN" || actualStatus == "" || actualStatus == undefined){
        $.ajax({
            url: appBaseUrl + "ajax/remoteUtil",
            dataType: "json",
            quietMillis: 500,
            type: "POST",
            data: { _action: "getUserDepartments", documentId: $("#_id").val()}
        }).done(function (result){
            if(result.status && result.items.length > 0){
                $(".msg-empty-pa").hide();
                if($("#_id").val() == "0" || $("#_id").val() == ""){
                    $("#department").append("<option value=\"\" selected>Selecione</option>");
                }
                result.items.forEach(function(obj){
                    $("#department").append("<option value=\"" + obj.id + "\" " + (obj.selected ? "selected" : "") + ">" + obj.name + " (" + (obj.power == "E" ? "Poder Executivo" : "Poder Legislativo")+ ")</option>");
                })
            }
        }).fail(function (){
            createAlert('Oops!','Falha ao obter lista de departamentos / órgãos.','error');
        });
    
        $("#btSalve").parent().prepend("<button type=\"button\" id=\"btPreview\" class=\"btn btn-default font-weight-bold mr-5\"><i class=\"fad fa-eye\"></i> Preview</button>");
        $("#btSalve").parent().append("<button type=\"button\" id=\"btDraft\" class=\"btn btn-light-warning font-weight-bold mr-5\"><i class=\"far fa-file\"></i> Salvar como Rascunho</button>");
        $("#btSalve").parent().append("<button type=\"button\" id=\"btConfirm\" class=\"btn btn-light-info font-weight-bold mr-5\"><i class=\"fas fa-file-export\"></i> Enviar Para Homologação</button>");
        $("#btSalve").parent().append("<input type=\"hidden\" id=\"status_new\" name=\"status_new\"/>");
        $("#btSalve").parent().append("<input type=\"hidden\" id=\"content_new\" name=\"content_new\"/>");
        $("#btSalve").parent().append("<input type=\"hidden\" id=\"_no_redirect\" name=\"_no_redirect\"/>");
        $("#btSalve").parent().append("<input type=\"hidden\" id=\"status_old\" name=\"status_old\" value=\"" + actualStatus + "\"/>");
        if($("#_userLevel").val() == "Administrator" && (actualStatus == "AH" || actualStatus == "AP")){
            $("#btSalve").parent().append("<button type=\"button\" id=\"btSimpleSave\" class=\"btn btn-light-primary font-weight-bold mr-5\"><i class=\"fas fa-save\"></i> Salvar</button>");
        }
        $("#btSalve").remove();
        $("#btCancel").addClass("float-left mt-5");
        $("#btPreview").click(function(){
            showDocumentPreview();
        });
        $("#btDraft").click(function(){
            confirmSaveDraft();
        });
        $("#btConfirm").click(function(){
            confirmSaveToApproval();
        });
        $("#btSimpleSave").click(function(){
            confirmSimpleSave();
        });
        if($("#_id").val() != "0"){
            $("#file").rules("remove");
            $("#file").attr("required", false);
        }


        function showDocumentPreview(){
            var message = null;
            var content = tinymce.get('content').getContent();
            content = content.replaceAll('"', '\\chr_34\\');
            if($("#title").val() == ""){
                message = "É preciso informar o título";
            } else if(content == ""){
                message = "É preciso informar o conteúdo";
            } else if($("#department").val() == ""){
                message = "É preciso informar o departamento";
            } else if($("#subType").val() == ""){
                message = "É preciso informar a categoria e subcategoria do documento.";
            }
            if(message == null){
                $("#doc_preview").remove();
                var html = "<form target=\"blank\" name=\"doc_preview\" id=\"doc_preview\" action=\"" + appBaseUrl + "doc-preview\" method=\"POST\">";
                        html+= "<input type=\"hidden\" name=\"preview_title\" value=\"" + $("#title").val() + "\" />";
                        html+= "<input type=\"hidden\" name=\"preview_content\" value=\"" + content + "\" />";
                       // html+= "<input type=\"hidden\" name=\"preview_content\" value=\"" + editor.getData() + "\" />";
                        html+= "<input type=\"hidden\" name=\"preview_department\" value=\"" + $("#department").val() + "\" />";
                        html+= "<input type=\"hidden\" name=\"preview_subtype\" value=\"" + $("#subType").val() + "\" />";
                    html+= "</form>";
                $("#kt_content").append(html);
                $("#doc_preview").submit();  
            } else {
                //createAlert("Atenção!", message, "error");
                Swal.fire({
                    title: "Atenção!",
                    html: message,
                    icon: "warning",
                    allowOutsideClick: false,
                    showCancelButton: false,
                    confirmButtonText: "Ok",
                    customClass: {
                        confirmButton: "btn font-weight-bold btn-light-info",
                    }
                });
            }
        }


        function confirmSaveDraft(){
            Swal.fire({
                title: "Confirmação!",
                html: "Você está prestes a salvar este documento como um rascunho.<br>O mesmo NÃO será enviado para homologação, e poderá ser alterado a qualquer momento.<br><br>Deseja continuar ?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sim, continuar",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-info",
                    cancelButton: "btn font-weight-bold btn-light"
                }
            }).then(function (result) {
                if (result.value) {
                    var content = tinymce.get('content').getContent();
                    content = content.replaceAll('"', '\\chr_34\\');
                    $("#status_new").val("RN");
                    $("#content_new").val(content);
                    $("#_no_redirect").val("false");
                    $("#formDefault").submit();
                }
            });
        }


        function confirmSaveToApproval(){
            Swal.fire({
                title: "Confirmação!",
                html: "Você está prestes a enviar este documento para homologação.<br>Este processo é irreversível.<br>Caso você deseje alterar este documento futuramente, antes da homologação, então é recomendável que o mesmo seja salvo como rascunho.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Quero enviar para homologação",
                cancelButtonText: "Cancelar",
                reverseButtons: false,
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-info",
                    cancelButton: "btn font-weight-bold btn-light"
                }
            }).then(function (result) {
                if (result.value) {
                    var content = tinymce.get('content').getContent();
                    content = content.replaceAll('"', '\\chr_34\\');
                    $("#content_new").val(content);
                    $("#status_new").val("AH");
                    $("#_no_redirect").val("false");
                    $("#formDefault").submit();
                }
            });
        }

         function confirmSimpleSave(){
            Swal.fire({
                title: "Confirmação!",
                html: "Você está prestes a salvar este documento.<br>Os dados informados sobrescreverão os dados anteriores.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirmar",
                cancelButtonText: "Cancelar",
                reverseButtons: false,
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-info",
                    cancelButton: "btn font-weight-bold btn-light"
                }
            }).then(function (result) {
                if (result.value) {
                    var content = tinymce.get('content').getContent();
                    content = content.replaceAll('"', '\\chr_34\\');
                    $("#content_new").val(content);
                    $("#status_new").val(actualStatus);
                    $("#_no_redirect").val("true");
                    $("#formDefault").submit();
                }
            });
        }
    } else {
        var statusDesc = "";
        $(".form-control").attr("disabled", true);
        $(".card-footer").remove();
        switch(actualStatus){
            case "AH" : statusDesc = "está aguardando homologação"; break;
            case "AP" : statusDesc = "está aguardando publicação"; break;
            case "PB" : statusDesc = "já foi publicado"; break;
        }
        Swal.fire({
            title: "Atenção!",
            html: "O documento selecionado " + statusDesc + " e não pode ser editado.",
            icon: "warning",
            allowOutsideClick: false,
            showCancelButton: false,
            confirmButtonText: "Ok",
            customClass: {
                confirmButton: "btn font-weight-bold btn-light-info",
            }
        }).then(function (result) {
            if (result.value) {
                window.location = appBaseUrl + "admin/Document/List";
            }
        });
    }
});

