<?php $navLocation = 'register';?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <?php include 'mod_head.php'?>
</head>
<script>var KTAppSettings = { "breakpoints": { "sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400 }, "colors": { "theme": { "base": { "white": "#ffffff", "primary": "#3699FF", "secondary": "#E5EAEE", "success": "#1BC5BD", "info": "#8950FC", "warning": "#FFA800", "danger": "#F64E60", "light": "#E4E6EF", "dark": "#181C32" }, "light": { "white": "#ffffff", "primary": "#E1F0FF", "secondary": "#EBEDF3", "success": "#C9F7F5", "info": "#EEE5FF", "warning": "#FFF4DE", "danger": "#FFE2E5", "light": "#F3F6F9", "dark": "#D6D6E0" }, "inverse": { "white": "#ffffff", "primary": "#ffffff", "secondary": "#3F4254", "success": "#ffffff", "info": "#ffffff", "warning": "#ffffff", "danger": "#ffffff", "light": "#464E5F", "dark": "#ffffff" } }, "gray": { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" } }, "font-family": "Poppins" };</script>
<style>
  .dow{
    font-weight: bold !important;
  }
</style>
<body class="landing-page" >
  <!-- Navbar -->
  <?php //include 'mod_nav.php' ?>
  <!-- End Navbar -->
  <div class="wrapper">
    <div class="section section-hero-short section-shaped">
      <div class="shape shape-style-1 shape-primary">
        <span class="span-150"></span>
        <span class="span-50"></span>
        <span class="span-75"></span>
        <span class="span-100"></span>
        <span class="span-75"></span>
        <span class="span-150"></span>
        <span class="span-50"></span>
        <span class="span-100"></span>
      </div>
      <div class="page-header">
          <div class="container shape-container d-flex align-items-center py-lg">
          <div class="col px-0">
            <div class="row align-items-center justify-content-center">
         
            </div>
          </div>
        </div>
      </div>
      <div class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
          <polygon class="fill-white" points="2560 0 2560 100 0 100"></polygon>
        </svg>
      </div>
    </div>


    <div class="section features-6">
      <div class="container">
        <div class="card card-profile shadow mt--300">
          <div class="px-4">
            <div class="row">
              <div class="col-lg-12 text-center mt-5">
                <img src="<?php echo base_url("assets/img/logo.png") ?>"/>
                <h4 class="text-center mt-2">Diário Oficial Eletrônico - Município de Francisco Beltrão - PR</h4>
              </div>
              <div class="row mb-5">
                <div class="col-lg-6 col-md-6 col-sm-12 pr-2">
                  <div class="col-12 d-flex align-items-stretch">
                    <div class="info bg-soft-primary info-horizontal mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-file-search text-white"></i>
                      </div>
                      <div class="description pl-4">
                        <h5 class="title">Pesquisa de Publicações</h5>
                        <p>Selecione as opções de filtros e clique em consultar.</p>

                        <form name="documentForm" id="documentForm" method="POST" action="<?php echo base_url('ajax/remoteUtilExternal') ?>">
                            <input type="hidden" name="_action" id="_action" value="searchDocuments"/>
                            <input type="hidden" name="page" id="page" value="1"/>
                          <div class="form-group">
                            <select class="form-control" name="power" id="power" title="Busca por órgão">
                              <option value="">Selecione o Órgão</option>
                              <option value="E">Poder Executivo</option>
                              <option value="L">Poder Legislativo</option>
                            </select>
                          </div>
                          <div class="form-group">
                              <select class="form-control" name="department" id="department" disabled="disabled" title="Busca por tipo de matéria">
                                <option value="">Selecione a Matéria</option>
                              </select>
                          </div>
                          <div class="form-group">
                            <input name="title" id="title" type="text" class="form-control" placeholder="Título da publicação" title="Busca por título da publicação" alt="Busca por título da publicação"/>
                          </div>
                          <div class="form-group">
                            <input name="word" id="word" type="text" class="form-control" placeholder="Palavra Chave" title="Busca por palavra chave" alt="Busca por palavra chave"/>
                          </div>
                          <div class="form-inline pt-0 pl-0 pr-0">
                            <div class="col-6 pl-0 pr-1">
                              <input name="dateIni" id="dateIni" type="text" class="form-control date-input" placeholder="Data inicial" title="Busca por data inicial da publicação" alt="Busca por data inicial da publicação" style="width: 99%"/>
                            </div>
                            <div class="col-6 pl-1 pr-0 text-right">
                              <input name="dateEnd" id="dateEnd" type="text" class="form-control date-input" placeholder="Data Final" title="Busca por data final da publicação" alt="Busca por data final da publicação" style="width: 99%"/>
                            </div>
                          </div>
                          <div class="col-md-6 col-lg-6 col-sm-12 float-right mt-3 mr-0 pr-0 pl-0">
                            <button id="btSearchDocuments" type="button" class="btn btn-block btn-primary float-right" alt="Pesquisar" title="Pesquisar" style="text-align: right">Pesquisar <i class="fad fa-chevron-double-right" ></i></button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>  
                
                <div class="col-lg-6 col-md-6 col-sm-12 pl-2">
                  <div class="col-12 d-flex align-items-stretch">
                    <div class="info bg-soft-primary info-horizontal mt-5">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-file-invoice  text-white"></i>
                      </div>
                      <div class="description pl-4">
                        <h5 class="title">Validação de Documentos</h5>
                        <p>Informe o código de certificação que consta no rodapé do documento para confirmar sua autenticidade.</p>
                        <form name="validationForm" id="validationForm" method="GET" target="_blank">  
                          <input type="hidden" value="validatePublication" name="_action" id="_action"/>
                          <div class="form-group mb-3">
                            <input name="code" id="code" type="text" class="form-control" placeholder="Código de Validação" autocomplete="off" required="">
                          </div>
                          <div class="col-md-6 col-lg-6 col-sm-12 float-right mr-0 pr-0 pl-0">
                            <button id="btValidateDocument" type="button" class="btn btn-block btn-primary float-right" alt="Validar" title="Validar" style="text-align: right">Validar <i class="fad fa-chevron-double-right" ></i></button>
                          </div>
                          <div class="col-md-6 col-lg-6 col-sm-12 float-left ml-0 pl-0 pt-3">
                            <a class="mt-2" href="javascript:;" id="lnkShowCode">Não encontrou o código ? </a>
                          </div>
  
                        </form>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 align-items-stretch">
                    <div class="info bg-soft-primary info-horizontal mt-2">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-newspaper  text-white"></i>
                      </div>
                      <form name="editionForm" id="editionForm" method="POST" action="<?php echo base_url('ajax/remoteUtilExternal') ?>">
                          <input type="hidden" name="_action" id="_action" value="searchEditions"/>
                          <input type="hidden" name="pageEdition" id="pageEdition" value="1"/>
                          <div class="description pl-4">
                            <h5 class="title">Última Publicação</h5>
                            <div class="col-12 mb-3 pl-0">
                              <?php
                                if($edition instanceof \Entity\Edition){
                                    echo "<a class=\"text-default\" href=\"".base_url("show-edition/" . $edition->getHash()) . "\" target=\"blank\"> Clique aqui para visualizar a edição completa do Diário Oficial, publicado em <strong>" . dateExtense($edition->getPublicationDate(), false) . "</strong></a>";
                                } else {
                                    echo "Não constam edições publicadas até o momento.";
                                }
                              ?>
                            </div>

                            <div class="col-md-6 col-lg-6 col-sm-12 float-right mr-0 pr-0 pl-0">
                              <button type="button" class="btn btn-block btn-primary float-right" id="btShowDateFilter" alt="Filtrar por Data" title="Filtrar por Data" style="text-align: right">Filtrar por Data <i class="fad fa-calendar" ></i></button>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 float-left ml-0 pl-0 pt-3">
                              <a class="mt-2" href="javascript:;" id="btShowAllEditions">Listar todas edições</a>
                            </div>

                          </div>
                      </form>  
                      <div style="clear: both"></div>  
                    </div>
                  </div>
                </div>                  
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <table class="table table-head-custom table-head-bg  table-vertical-center table-hover">
                  <thead id="headerResults"></thead>
                  <tbody id="bodyResults">
                  </tbody>
                </table>
                <div class="alert alert-warning text-center" style="display:none" id="divNoResult">Não constam registros para a pesquisa realizada.</div>
                <div class="alert alert-warning text-center" style="display:none" id="divLoading"><strong>Processando!</strong> Por favor, aguarde...</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php include 'mod_footer.php'?>
  
  </div>
  <!--   Core JS Files   -->
  <?php include 'mod_script.php' ?>

</body>

</html>
<script>
$(document).ready(function() {
    $("#dateIni").mask("00/00/0000");
    $("#dateEnd").mask("00/00/0000");

    $("#btSearchDocuments").on("click", function(){
        var form = $('#documentForm');
        var dateIni = $('#dateIni').val();
        var dateEnd = $('#dateEnd').val();
        $("#divLoading").show();
        $.ajax({
           url: $(form).attr('action'), 
           type: 'POST',
           data: $(form).serialize(), 
           dataType: 'json',
           success: function (response) {
              $("#divLoading").hide();
              if(response.status){
                  $("#divNoResult").hide();
                  $("#headerResults").html("");
                  $("#bodyResults").html("");
                  if(response.results.length > 0){
                      $("#headerResults").html("<tr style=\"font-weight: bold; font-size: 0.9rem\"><td>Título</td><td class=\"d-none d-md-block\">Entidade</td><td>Data</td><td class=\"d-none d-md-block\"></td></tr>");
                      response.results.forEach(function(obj){
                          $("#bodyResults").append("<tr style=\"font-size: 0.9rem\">" +
                                                      "<td><a href=\"" + appBaseUrl + "show-document/" + obj.hash + "\" target=\"_blank\"><strong>" + obj.title + "</strong></a><br><em>" + obj.department + "</em></td>"  +
                                                      "<td class=\"d-none d-md-block\">" + (obj.power == "L" ? "Poder Legislativo" : "Poder Executivo") + "</td>" + 
                                                      "<td>" + obj.date + "</td>" + 
                                                      "<td class=\"d-none d-md-block text-right\"><a href=\"" + appBaseUrl + "show-document/" + obj.hash + "\" target=\"_blank\"><i class=\"fad fa-search\"></i></a> </td>" + 
                                                    "</tr>");
                      });
                  } else {
                      $("#divNoResult").show();
                  }
              } else{
                  createAlert('Lamento !', "Ocorreu um erro ao realizar a pesquisa: " + response.message, 'error');
              }    
            },
            error: function (err) {
                createAlert('Lamento !','Algo não saiu como esperado.', 'error');
            }
        }).always(function() {
            $.unblockUI();
        });
    });


    $("#power").on("change", function(){
      if($(this).val() == ""){
        $('#department').attr("disabled", true);
      } else {
        $.ajax({
           url: appBaseUrl + "ajax/remoteUtilExternal", 
           type: 'POST',
           data: {_action: "getDepartments", power: $(this).val()}, 
           dataType: 'json',
           success: function (response) {
              if(response.status){
                $('#department').attr("disabled", false);
                  if(response.results.length > 0){
                    $("#department").html("<option selected value=\"\">Selecione a Matéria</option>");
                      response.results.forEach(function(obj){
                          $("#department").append("<option value=\"" + obj.id + "\">" + obj.label + "</option>");
                      });
                  }
              } else {
                  createAlert('Lamento !', "Ocorreu um erro ao obter a lista de matérias.", 'error');
              }    
            },
            error: function (err) {
                createAlert('Lamento !','Ocorreu um erro ao obter a lista de matérias.', 'error');
            }
        }).always(function() {
            $.unblockUI();
        });
      }
    });
      


    $("#btShowAllEditions").on("click", function(){
        searchEditions("ALL", null, null);
    });



    function searchEditions(mode, dateIni, dateEnd){
        var form = $('#editionForm');
        $("#divLoading").show();
        $.ajax({
            url: $(form).attr('action'), 
            type: 'POST',
            data: {_action: "searchEditions", dateIni: dateIni, dateEnd: dateEnd, mode: mode, page: $('#pageEdition').val()}, 
            dataType: 'json',
            success: function (response) {
              $("#divLoading").hide();
                if(response.status){
                    $("#divNoResult").hide();
                    $("#headerResults").html("");
                    $("#bodyResults").html("");
                    if(response.results.length > 0){
                      $("#headerResults").html("<tr style=\"font-weight: bold; font-size: 0.9rem\"><td>Edição</td><td>Data</td><td class=\"d-none d-md-block\"></td></tr>");
                      response.results.forEach(function(obj){
                        $("#bodyResults").append("<tr style=\"font-size: 0.9rem\">" +
                                                    "<td><a href=\"" + appBaseUrl + "show-edition/" + obj.hash + "\" target=\"_blank\"><strong>" + obj.title + "</strong></a><br><em class=\"text-muted\">Tipo: " + obj.type + "</em></td>"  +
                                                    "<td>" + obj.date + "</td>" + 
                                                    "<td class=\"d-none d-md-block text-right\"><a href=\"" + appBaseUrl + "show-edition/" + obj.hash + "\" target=\"_blank\"><i class=\"fad fa-search\"></i></a> </td>" + 
                                                  "</tr>");
                      });
                    } else {
                        $("#divNoResult").show();
                    }
                }else{
                    createAlert('Lamento !', "Ocorreu um erro ao realizar a pesquisa: " + response.message, 'error');
                }    
            },
            error: function (err) {
                createAlert('Lamento !','Ocorreu um erro ao realizar a pesquisa.', 'error');
            }
        }).always(function() {
            $.unblockUI();
        });
    }


    $("#btValidateDocument").on("click", function(){
        var form = $('#validationForm');
        var code = $('#code').val();
        if(code != ""){
          $.ajax({
            url: appBaseUrl + "ajax/remoteUtilExternal", 
            type: 'POST',
            data: $(form).serialize(), 
            dataType: 'json',
            success: function (response) {
                if(response.status){
                    form.attr("action", appBaseUrl + (response.type == "DOCUMENT" ? "show-document/" : "show-edition") + response.hash);
                    form.submit();
                  } else { 
                    createAlert('Atenção !', response.message, 'error');
                }    
              },
              error: function (err) {
                  createAlert('Lamento !','Algo não saiu como esperado.', 'error');
              }
          }).always(function() {
              $.unblockUI();
          });
        } else {
            createAlert('Atenção !','É preciso informar o código do documento para realizar a pesquisa.', 'error');
        }
    });


    $("#lnkShowCode").on("click", function(){
        Swal.fire({
            title: "Atenção!",
            html: "O código de validação é indicado ao final de cada documento publicado, conforme exemplo abaixo:<br><br>" +
                  "<img src=\"" + appBaseUrl + "assets/img/sample_code.png\">",
            icon: "info",
            allowOutsideClick: false,
            showCancelButton: false,
            confirmButtonText: "Ok",
            customClass: {
                confirmButton: "btn btn-sm btn-light-info",
            }
        }).then(function (result) {});
    });



    var dateIniEdition;
    var dateEndEdition;
    $("#btShowDateFilter").on("click", function(){
        Swal.fire({
            title: "Atenção!",
          //  html: "Informe a data inicial e final para realizar a pesquisa.<br>" +
          //        "<label>Data Inicial:</label> <input type=\"text\" id=\"dateIniEdition\" class=\"swal2-input\"><br>" +
           //       "<label>Data Final:</label> <input type=\"text\" id=\"dateEndEdition\" class=\"swal2-input\">",

              html: '<span style="font-size: 12px">Informe a data inicial e final para realizar a pesquisa.</span><br>' +
                          '<div class="form-inline pt-3 mb-3 pl-0 pr-0">' +
                            '<div class="col-6 pl-0 pr-1">' +
                              '<input name="dateIniEdition" id="dateIniEdition" type="text" class="form-control date-input" placeholder="Data inicial" title="Busca por data inicial da publicação" alt="Busca por data inicial da publicação" style="width: 99%"/>' +
                            '</div>' +
                           ' <div class="col-6 pl-1 pr-0 text-right">'+
                              '<input name="dateEndEdition" id="dateEndEdition" type="text" class="form-control date-input" placeholder="Data Final" title="Busca por data final da publicação" alt="Busca por data final da publicação" style="width: 99%"/>' +
                           '</div>' +
                          '</div>' +
                          '<div class="alert alert-info"><a href="http://www.diariomunicipal.com.br/amp/" target="blank" style="color: #fff; text-decoration: underline" >Clique aqui</a> para consultar publicações anteriores a 01 de Outubro de 2025.</div>',
            icon: "info",
            allowOutsideClick: false,
            showCancelButton: true,
            confirmButtonText: "Pesquisar",
            cancelButtonText: "Cancelar",
            didOpen: () => {
                $('#dateIniEdition').datepicker({
                    dateFormat: 'dd/mm/yyyy', 
                    todayHighlight: true,
                    language: 'pt-BR',
                    autoclose: true,
                    startDate: new Date(2025, 9, 1),
                      onSelect: function(dateText) {
                          dateIniEdition = dateText;
                      }
                });
                $('#dateEndEdition').datepicker({
                    dateFormat: 'dd/mm/yyyy', 
                    todayHighlight: true,
                    language: 'pt-BR',
                    autoclose: true,
                    startDate: new Date(2025, 9, 1),
                    onSelect: function(dateText) {
                        dateEndEdition = dateText;
                    }
                });
            },
            customClass: {
                confirmButton: "btn btn-sm btn-light-info",
                cancelButton: "btn btn-sm btn-default",
            },
            preConfirm: () => {
                return document.getElementById('dateIniEdition').value + "|" + document.getElementById('dateEndEdition').value;
            }
        }).then((result) => {
          if (result.isConfirmed) {
             var dates = result.value.split("|");
            console.log("INI", dates[0]);
            console.log("END", dates[1]);
             searchEditions("DATE", dates[0], dates.length > 0 ? dates[1] : null);
          }
        });
    });

});
</script>