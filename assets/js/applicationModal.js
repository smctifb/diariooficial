
/**
*
* Função genérica que irá instanciar a função de pré abertura do modal
* Demais funções complementares quando utilizadas estão alocadas no listFunction.js
*
**/
function actionModalGeneric(element){
  let actionFunction = $(element).data('action-function');
  if (typeof window[actionFunction] === 'function') {
        window[actionFunction](element); 
  }
}

function actionOfficialletterManager(element){
  let modal = $(element).data('modal-target');
  let entityId = $(element).data('entity-id');
  getOfficialLetter(entityId, modal);
}


function actionBookingQrcode(element){
  let modal = $(element).data('modal-target');
  let qrCode = $(element).data('attribute-qrcode');
  let studentName = $(element).data('attribute-student-name');
  let kitName = $(element).data('attribute-kit-name');
  let establishmentName = $(element).data('attribute-establishment-name')
  $(modal).modal('show');

  

  $('#grid-qrcode-information').html(templateInformationBooking(kitName, studentName, establishmentName));
  
  $('#grid-qrcode').html("");

  $('#grid-qrcode').kjua({
    text: qrCode,
    fill: '#127261',
    back: '#fff',
    rounded: 80,
    fontcolor: '#127261',
    size: 350
  });
}

