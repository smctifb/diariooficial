$(document).ready(function(){
  $('.dateBr').mask('00/00/0000');
  $('.time').mask('00:00:00');
  $(".cnpj").mask("00.000.000/0000-00");
  $('.date_time').mask('00/00/0000 00:00:00');
  $('.card_validate').mask('00/00');
  $('.rg').mask('00.000.000-0'); 
  $('.cpf').mask("000.000.000-00");  
  $('.cep').mask('00000-000');
  //$('.phone').mask('(00) 0 0000-0000');
  $('.phone_us').mask('(000) 000-0000');
  $('.mixed').mask('AAA 000-S0S');
  $('.cpf').mask('000.000.000-00', {reverse: true});
  $('.money').mask('000.000.000.000.000,00', {reverse: true});
  $('.money2').mask("#.##0,00", {reverse: true, maxlength: false});
  $('.ip_address').mask('0ZZ.0ZZ.0ZZ.0ZZ', {translation: {'Z': {pattern: /[0-9]/, optional: true}}});
  $('.ip_address').mask('099.099.099.099');
  $('.percent').mask('##0,00%', {reverse: true});
  $('.clear-if-not-match').mask("00/00/0000", {clearIfNotMatch: true});
  $('.placeholder').mask("00/00/0000", {placeholder: "__/__/____"});

  var phoneMask = {
    onKeyPress: function(phone, e, field, options) {
        var masks = ['(00) 0000-00000', '(00) 00000-0000'];
        var mask = (phone.length > 14) ? masks[1] : masks[0];
        $('.phone').mask(mask, options);
    }
};
$('.phone').mask('(00) 0000-00000', phoneMask);

});

