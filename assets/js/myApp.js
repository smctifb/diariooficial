var sweetAlertDefault =  Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success",
      cancelButton: "btn btn-light"
    },
    buttonsStyling: false
});


$(document).ready(function () {   
    goLink();
   /* $('.date-time').datetimepicker({
        locale: 'pt',
        format: 'DD/MM/YYYY HH:mm', // Formato de data e hora
        allowInputToggle: true // Permite que o usuário digite o valor
    });*/
    
    $(".date-time").mask("00/00/0000 00:00");
    
    $('.money').mask('000.000.000.000.000,00', {reverse: true});
    $('.money2').mask("#.##0,00", {reverse: true, maxlength: false});

    $(".menu-click").click(function () {
        KTApp.blockPage({state: "danger"});
    });


    $('.toggle-password').click(function() { 
        var $input = $(this).closest('.input-group').find('.form-control');
        var $icon = $(this).find('i');

        if ($input.prop('type') === 'password') {
            $input.prop('type', 'text');
            $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            $input.prop('type', 'password');
            $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });

    $(".select2").select2();

   
   
    if ($('.tagify-input').length > 0) {
        console.log('up in');
        var inputTagify = $('.tagify-input')[0]; 
        var tagifyGeneric = new Tagify(inputTagify, {
            transformTag: function(tagData) {
                tagData.class = 'tagify__tag tagify__tag--success';
            }
        });
        $(inputTagify).data('tagify', tagifyGeneric);
    }

    // Inicializa o select2 com o template de exibição
    $(".select2-with-template").select2({
        templateResult: formatOption,
        templateSelection: formatSelection
    });


    function formatOption(option) {
        if (!option.id) {
            return option.text;
        }
    
        var additionalInfo1 = $(option.element).data('info1');
        var additionalInfo2 = $(option.element).data('info2');
    
        var $option = $(
            '<div><strong>' + option.text + '</strong><br>' +
            '<small>' + additionalInfo1 + ' - ' + additionalInfo2 + '</small></div>'
        );
    
        return $option;
    }

    // fim do select2 com template

    $(".select2-link-entity").select2({
        ajax: {
            url: appBaseUrl+"ajax/searchRemoteSelect",
            dataType: 'json',
            method: 'POST',
            delay: 250,
            data: function(params) {

                return {
                    query: params.term, 
                    entity: $(this).data('remote-entity'),
                    fields: $(this).data('remote-fields'), 
                    page: params.page
                };
            },
            processResults: function(data, params) {
                params.page = params.page || 1;
                return { results: data.items};
            },
        },
        escapeMarkup: function(markup) {
            return markup;
        }, 
        placeholder: $(this).data('remote-placeholder'),
        allowClear: true,
        minimumInputLength: 3,
        language: "pt-BR",
        templateResult: formatRepo, // omitted for brevity, see the source of this page
        templateSelection: formatRepoSelection // omitted for brevity, see the source of this page
    });

    var t;
   /* t = KTUtil.isRTL() ? {
        leftArrow: '<i class="la la-angle-right"></i>',
        rightArrow: '<i class="la la-angle-left"></i>'
    } : {
        leftArrow: '<i class="la la-angle-left"></i>',
        rightArrow: '<i class="la la-angle-right"></i>'
    };*/

    t = KTUtil.isRTL() ? {
        leftArrow: '<i class="fas fa-arrow-circle-right"></i>',
        rightArrow: '<i class="fas fa-arrow-circle-left"></i>'
    } : {
        leftArrow: '<i class="fas fa-arrow-circle-left"></i>',
        rightArrow: '<i class="fas fa-arrow-circle-right"></i>'
    };

    $(".date-input").datepicker({
        rtl: KTUtil.isRTL(),
        todayHighlight: true,
      //  todayBtn: "linked",
        autoclose: true,
        startDate: new Date(2025, 9, 1),
        language: 'pt-BR',
        orientation: "bottom left",
        templates: t,
        dateFormat: 'dd/mm/yyyy'
    });

    $(".time-input").timepicker({
        rtl: KTUtil.isRTL(),
        //todayHighlight: false,  // Não é necessário para timepicker
        language: 'pt-BR',
        //orientation: "bottom left",
        //templates: t,
        showMeridian: false,  // Usar 24 horas em vez de AM/PM
        //minuteStep: 1,        // Passo de minutos
        //defaultTime: false,    // Não preencher o campo automaticamente
        format: 'HH:mm'        // Formato de horas
    });

    $("[data-switch=true]").bootstrapSwitch();
  
  
});

function loadGenericSelect2(){
    $(".select2-link-entity").select2({
        ajax: {
            url: appBaseUrl+"ajax/searchRemoteSelect",
            dataType: 'json',
            method: 'POST',
            delay: 250,
            data: function(params) {

                return {
                    query: params.term, 
                    entity: $(this).data('remote-entity'),
                    fields: $(this).data('remote-fields'), 
                    page: params.page
                };
            },
            processResults: function(data, params) {
                params.page = params.page || 1;
                return { results: data.items};
            },
        },
        escapeMarkup: function(markup) {
            return markup;
        }, 
        placeholder: $(this).data('remote-placeholder'),
        allowClear: true,
        minimumInputLength: 3,
        language: "pt-BR",
        templateResult: formatRepo, 
        templateSelection: formatRepoSelection 
    });
}

function goLink(){
    $(document).on("click", ".go-link", function(e) {
        e.preventDefault();
        const goLink = $(this).data('go-link');
        const target = $(this).data('go-link-target') || '_self'; 
        window.open(goLink, target);
    });
}

function formatSelection(option) {
    return option.text;
}

function formatRepo(repo) { 
    if (repo.loading) return repo.text;
        var markup = "<div class='select2-result-repository clearfix'>" +
    "<div class='select2-result-repository__meta'>" +
    "<div class='select2-result-repository__title'>" + repo.id+" - "+repo.field01 +  "</div>";

    markup += "<div class='select2-result-repository__statistics'>" +
    "<div class='select2-result-repository__stargazers'>" + repo.field02 + "</div>" +
    "</div>" +
    "</div></div>";
    return markup;
}

function formatRepoSelection(repo) {
    if (repo.id != undefined && repo.field01 != undefined){
        return repo.id+' - '+repo.field01;
    }else{
        return repo.text;
    }
   
}

function updateSelectField(value, remoteRelation, updateRemoteField, valueFormField, labelFormField, typeRemoteField, compareRemoteField, sessionVar) {
  obj = document.getElementById(updateRemoteField);
  if (value != "" && value != null) {
      if (typeRemoteField == "select" || typeRemoteField == "subselect") {
          removeOptions(obj);
          addOption(obj, "", "Carregando ...", true, true);
      }
  }
  $.ajax({
      method: "POST",
      url: appBaseUrl+"ajax/updateRemoteSelect",
      dataType: "json",
      data: {
          _action: "get_relation_data",
          value: value,
          remoteRelation: remoteRelation,
          updateRemoteField: updateRemoteField,
          valueFormField: valueFormField,
          labelFormField: labelFormField,
          typeRemoteField: typeRemoteField,
          compareRemoteField: compareRemoteField,
          sessionVar: sessionVar
      },
      success: function (data) {
          if (data.status) {
              removeOptions(obj);
              addOption(obj, "", "Selecione", true, true);
              objects = data.itens;
              for (var i = 0; i < objects.length; i++) {
                  labelField = objects[i].label;
                  valueField = objects[i].value;
                  if (labelField != null)
                      addOption(document.getElementById(updateRemoteField), valueField, labelField, false, false);
              }
          }else{
              removeOptions(obj);
              addOption(obj, "", "Selecione", true, true);
          }
      }
  });
}

function updateGenericSelectField(value, updateRemoteField, action) {
    let obj = document.getElementById(updateRemoteField);
    let objects = null;
    let labelField = '';
    let valueField = '';
    let isSelected = false;
    
    if (value != "" && value != null) {
        
        removeOptions(obj);
        addOption(obj, "", "Carregando ...", true, true);
        
    }
    $.ajax({
        method: "POST",
        url: appBaseUrl+"ajax/updateRemoteSelect",
        dataType: "json",
        data: {
            _action: action,
            value: value,
            updateRemoteField: updateRemoteField,
        },
        success: function (data) {
            if (data.status) {
                removeOptions(obj);
                addOption(obj, "", "Selecione", true, true);
                objects = data.itens;
                for (var i = 0; i < objects.length; i++) {
                    labelField = objects[i].label;
                    valueField = objects[i].value;
                    isSelected = objects[i].selected || false;
                    if (labelField != null)
                        addOption(document.getElementById(updateRemoteField), valueField, labelField, false, isSelected);
                }
            }else{
                removeOptions(obj);
                addOption(obj, "", "Selecione", true, true);
            }
        }
    });
}

function addOptionWithTemplate(obj, valor, label, selectedDefault, selected, additionalInfo1, additionalInfo2) {
    var newOption = new Option(label, valor, selectedDefault, selected);
    $(newOption).attr('data-info1', additionalInfo1);
    $(newOption).attr('data-info2', additionalInfo2);
    obj.options[obj.length] = newOption;
}

function updateGenericSelectFieldWithTemplate(value, updateRemoteField, action) {
    let obj = document.getElementById(updateRemoteField);
    let objects = null;
    let labelField = '';
    let valueField = '';
    let isSelected = false;
    let additionalInfo1 = '';
    let additionalInfo2 = '';
    
    if (value != "" && value != null) {
        
        removeOptions(obj);
        addOptionWithTemplate(obj, "", "Carregando ...", true, true, "", "");
        
    }
    $.ajax({
        method: "POST",
        url: appBaseUrl+"ajax/updateRemoteSelect",
        dataType: "json",
        data: {
            _action: action,
            value: value,
            updateRemoteField: updateRemoteField,
        },
        success: function (data) {
            if (data.status) {
                removeOptions(obj);
                addOptionWithTemplate(obj, "", "Selecione", true, true, "", "");
                objects = data.itens;
                for (var i = 0; i < objects.length; i++) {
                    labelField = objects[i].label;
                    valueField = objects[i].value;
                    isSelected = objects[i].selected || false;
                    additionalInfo1 = objects[i].info1 ?? ''; // Usando coalescência nula
                    additionalInfo2 = objects[i].info2 ?? '';
                    if (labelField != null)
                        addOptionWithTemplate(document.getElementById(updateRemoteField), valueField, labelField, false, isSelected, additionalInfo1, additionalInfo2);
                }
            }else{
                removeOptions(obj);
                addOptionWithTemplate(obj, "", "Selecione", true, true, "", "");
            }
        }
    });
}

function removeOptions(obj) {
  for (i = obj.length - 1; i >= 0; i--)
      obj.remove(i);
}

function formatPhoneBR(number) {
    // Remove caracteres não numéricos
    number = number.replace(/\D/g, '');

    // Verifica se o número tem o tamanho correto
    if (number.length === 10) {
        // Formato de telefone fixo: (xx) xxxx-xxxx
        return '(' + number.substring(0, 2) + ') ' + number.substring(2, 6) + '-' + number.substring(6, 10);
    } else if (number.length === 11) {
        // Formato de telefone celular: (xx) x xxxx-xxxx
        return '(' + number.substring(0, 2) + ') ' + number.substring(2, 3) + ' ' + number.substring(3, 7) + '-' + number.substring(7, 11);
    } else {
        // Se o número não tiver 10 ou 11 dígitos, retorna a string original
        return number;
    }
}

function formatReal(valor) {
    let numero = parseFloat(valor);
    if (!isNaN(numero)) {
        // Converte para string no formato de moeda brasileira
        return numero.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    } else {
        return 'R$ ---';
    }
}
function addOption(obj, valor, label, selectedDefault, selected) {
  var newOption = new Option(label, valor, selectedDefault, selected);
  obj.options[obj.length] = newOption;
}

function nameForWeb(nomeOriginal) {
   // Substitui caracteres acentuados por suas respectivas letras não acentuadas
   nomeOriginal = nomeOriginal.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
  
   // Remove caracteres especiais substituindo-os por um underline "_"
   nomeOriginal = nomeOriginal.replace(/[^\w\s]/gi, "_");
   
   // Remove espaços em branco
   nomeOriginal = nomeOriginal.replace(/\s+/g, "");
   
   return nomeOriginal;
}

function createLoad(msg){   
    $.blockUI({ css: { 
      border: 'none', 
      adding: '15px', 
      'z-index': 1000000,
      left: ($(window).width() - 280) /2 + 'px', 
      //backgroundColor: '#26273e', 
      '-webkit-border-radius': '10px', 
      '-moz-border-radius': '10px', 
      opacity: 1, 
      width: '280px',
      color: '#5e2f64' 
    }, message: '<div class="load-dialog"> <span><i class="fad fa-spinner-third fa-spin fa-2x"></i></span> <h3>'+msg+'</h3></div>'  }); 
}

function createAlert(title, msg, type){
    Swal.fire(
        title,
        msg,
        type
    )

    Swal.fire({
        title: title,
        text: msg,
        icon: type,
        customClass: {
            confirmButton: "btn font-weight-bold btn-primary",
            cancelButton: "btn font-weight-bold btn-default"
        }
    })
}
  
function createAlertFooter(title, msg, type, footer){
    Swal.fire({
        icon: type,
        title: title,
        text: msg,
        footer: footer
    })
}
  
function createAlertFormTop(msg){
    Swal.fire({
        position: 'top-end',
        icon: 'success',
        title: msg,
        showConfirmButton: false,
        timer: 3500
    })
}

function createAlertTemplate(alertText, sizeColumn, color, icon) {
    return `
        <div class="col-${sizeColumn}">
            <div class="alert alert-custom alert-notice alert-light-${color} fade show" role="alert">
                <div class="alert-icon"><i class="fad ${icon}"></i></div>
                <div class="alert-text">${alertText}</div>
                <div class="alert-close">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="ki ki-close"></i></span>
                    </button>
                </div>
            </div>
        </div>`;
}

function createButtonAction(buttonLabel, helperText) {
    return `
        <div class="col-12">
            <div class="form-group">
                <label>${buttonLabel}</label>
                <div class="col-12">
                    <a href="#" class="btn btn-light-success">
                        <i class="flaticon2-chat-1"></i> Success
                    </a>
                </div>
                <small class="form-text text-muted">${helperText}</small>
            </div>
        </div>
    `;
}

function createButtonGrid(buttonLabel, buttonText, buttonId, icon, colorClass, classSize) {
    return `
        <div class="${classSize}">
            <div class="form-group">
                <label>${buttonLabel}</label>
                <div class="col-12 pl-0">
                    <button id="${buttonId}" class="btn ${colorClass}">
                        <i class="${icon}"></i> ${buttonText}
                    </button>
                </div>
            </div>
        </div>
    `;
}

function limitString(str, limit) {
    // Removendo as tags HTML usando uma expressão regular
    let stringWithoutHtml = str.replace(/<[^>]*>/g, '');

    // Cortando a string para o limite de caracteres, se necessário
    if (stringWithoutHtml.length > limit) {
        return stringWithoutHtml.substring(0, limit);
    } else {
        return stringWithoutHtml;
    }
}

function loadGallery(){
    var imagens = $('.gallery-image');
    var imagemAtual;
  
    imagens.click(function(){
      imagemAtual = imagens.index(this);
      var src = $(this).attr('src');
      $('#imageModalSrc').attr('src', src);
    });
  
    $('#anterior, #proximo').click(function(){
      if($(this).attr('id') === 'proximo'){
        imagemAtual = (imagemAtual + 1) % imagens.length;
      } else {
        imagemAtual = (imagemAtual - 1 + imagens.length) % imagens.length;
      }
      $('#imageModalSrc').attr('src', $(imagens[imagemAtual]).attr('src'));
    });

    $('.gallery-container').on('mousedown', function(e) {
        this.style.cursor = 'grabbing';
        this.style.userSelect = 'none';
      
        let startX = e.pageX;
        let scrollLeft = this.scrollLeft;
      
        const onMouseMove = (e) => {
          const x = e.pageX - startX;
          this.scrollLeft = scrollLeft - x;
        };
      
        $(document).on('mousemove', onMouseMove);
      
        $(document).on('mouseup', () => {
          $(document).off('mousemove', onMouseMove);
          this.style.cursor = 'grab';
          this.style.removeProperty('user-select');
        });
      });
}