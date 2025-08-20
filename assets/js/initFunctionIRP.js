$(document).ready(function() {

   loadDellOptionEvent();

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

   function checkIfNotExistElement(id){
      var isChecked = true;

      if($("#grid-itens").find(".grid-item-"+id).length > 0){
         isChecked = false;
      }
         
      return isChecked;
   }

   function loadDellOptionEvent(){
      $(".item-remove").click(function(e){
         e.preventDefault();
         let element = $(this);
         if(element.data("item-saved")){
            var itemId = element.data("item-id");
            var itemEntityLink = element.data("item-entity-link");
            Swal.fire({
               title: "Atenção! Você está prestes a excluir um vinculo.",
               text: "O vínculo entre o Item e a "+itemEntityLink+" já foi salvo anteriormente. Deseja realmente excluir?",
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
                           _action: "delItemIRP", 
                           intentionRegisterPriceId: $("#_id").val(), 
                           itemId: itemId
                        }
                     }).done(function (result){
                        if(result.status){
                           element.closest('.grid-item').remove();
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
            element.closest('.grid-item').remove();
            checkMsgEmpty();
         }
      })
   }

   function checkMsgEmpty(){
      if($(".grid-item").length == 0){
         $(".msg-empty-pa").show();
      }else{
         $(".msg-empty-pa").hide();
      }
   }
   
});