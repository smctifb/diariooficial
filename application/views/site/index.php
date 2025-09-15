<?php $navLocation = 'register';?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <?php include 'mod_head.php'?>
</head>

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
                            <select class="form-control" name="department" id="department" title="Busca por órgão">
                              <option value="">Selecione o Órgão</option>
                              <?php
                                foreach($departments as $d){
                                  echo "<option value=\"" . $d->getId() . "\">" . $d->getName() . "</option>";
                                }
                              ?>
                            </select>
                          </div>
                          <div class="form-group">
                              <select class="form-control" name="type" id="type" title="Busca por tipo de publicação">
                                <option value="">Selecione o Tipo de Publicação</option>
                                <?php
                                  foreach($types as $t){
                                    echo "<option value=\"" . $t->getId() . "\">" . $t->getName() . "</option>";
                                  }
                                ?>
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
                              <input name="dateIni" id="dateIni" type="text" class="form-control" placeholder="Data inicial" title="Busca por data inicial da publicação" alt="Busca por data inicial da publicação"/>
                            </div>
                            <div class="col-6 pl-1 pr-0">
                              <input name="dateEnd" id="dateEnd" type="text" class="form-control" placeholder="Data Final" title="Busca por data final da publicação" alt="Busca por data final da publicação"/>
                            </div>
                          </div>
                          <div class="col-6 float-right mt-2 mr-0 pr-0">
                            <button id="btSearchDocuments" type="button" class="btn btn-primary float-right" alt="Pesquisar" title="Pesquisar">Pesquisar <i class="fas fa-chevron-double-right" ></i></button>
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
                        <h5 class="title">Validação de documentos</h5>
                        <p>Informe o código de certificação que consta no rodapé do documento para confirmar sua autenticidade.</p>
                        <form name="validationForm" id="validationForm" method="GET" target="_blank">  
                          <input type="hidden" value="validatePublication" name="_action" id="_action"/>
                          <div class="form-group ">
                            <input name="code" id="code" type="text" class="form-control" placeholder="Código de Validação" autocomplete="off" required="">
                          </div>
                          <div class="col-6 float-left ml-0 pl-0 pt-3">
                            <a class="mt-2" href="javascript:;" id="lnkShowCode">Não encontrou o código ? </a>
                          </div>
                          <div class="col-6  float-right mr-0 pr-0">
                            <button id="btValidateDocument" type="button" class="btn btn-primary float-right" alt="Validar" title="Validar">Validar <i class="fas fa-chevron-double-right" ></i></button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 d-flex align-items-stretch">
                    <div class="info bg-soft-primary info-horizontal mt-2">
                      <div class="icon icon-shape icon-shape-primary rounded-circle">
                          <i class="fad fa-newspaper  text-white"></i>
                      </div>
                      <form name="editionForm" id="editionForm" method="POST" action="<?php echo base_url('ajax/remoteUtilExternal') ?>">
                          <input type="hidden" name="_action" id="_action" value="searchEditions"/>
                          <input type="hidden" name="pageEdition" id="pageEdition" value="1"/>
                          <div class="description pl-4">
                            <h5 class="title">Última Publicação</h5>
                            <a href="<?php echo base_url("show-edition/" . $edition->getHash()) ?>" target="blank"> Clique aqui para visualizar a edição completa do Diário Oficial, publicado em <strong><?php echo dateExtense($edition->getPublicationDate(), false) ?>.</strong></a>
                          </div>
                          <div class="col-12 mt-2 mr-0 pr-0">
                            <button type="button" class="btn btn-primary float-right b" id="btShowAllEditions" mode="all" alt="Listar Todas Edições" title="Listar Todas Edições">Ver Todas <i class="fas fa-list" ></i></button>
                            <button type="button" class="btn btn-light float-right mr-2" id="btShowDateFilter" alt="Filtrar por Data" title="Filtrar por Data">Filtrar Por Data <i class="far fa-calendar" ></i></button>
                          </div>
                      </form>    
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
        $.ajax({
           url: $(form).attr('action'), 
           type: 'POST',
           data: $(form).serialize(), 
           dataType: 'json',
           success: function (response) {
              if(response.status){
                  $("#divNoResult").hide();
                  $("#headerResults").html("");
                  $("#bodyResults").html("");
                  if(response.results.length > 0){
                      $("#headerResults").html("<tr style=\"font-weight: bold; font-size: 0.9rem\"><td>Título</td><td>Órgão</td><td>Data</td><td></td></tr>");
                      response.results.forEach(function(obj){
                          $("#bodyResults").append("<tr style=\"font-size: 0.9rem\">" +
                                                      "<td><strong>" + obj.title + "</strong><br><em>" + obj.type + "</em></td>"  +
                                                      "<td>" + obj.department + "</td>" + 
                                                      "<td>" + obj.date + "</td>" + 
                                                      "<td><a href=\"" + appBaseUrl + "show-document/" + obj.hash + "\" target=\"_blank\"><i class=\"fad fa-search\"></i></a> </td>" + 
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
      


    $("#btShowAllEditions").on("click", function(){
        searchEditions("ALL", null, null);
    });



    function searchEditions(mode, dateIni, dateEnd){
        var form = $('#editionForm');
        $.ajax({
            url: $(form).attr('action'), 
            type: 'POST',
            data: {_action: "searchEditions", dateIni: dateIni, dateEnd: dateEnd, mode: mode, page: $('#pageEdition').val()}, 
            dataType: 'json',
            success: function (response) {
                if(response.status){
                    $("#divNoResult").hide();
                    $("#headerResults").html("");
                    $("#bodyResults").html("");
                    if(response.results.length > 0){
                      $("#headerResults").html("<tr style=\"font-weight: bold; font-size: 0.9rem\"><td>Edição</td><td>Tipo</td><td>Data</td><td></td></tr>");
                      response.results.forEach(function(obj){
                        $("#bodyResults").append("<tr style=\"font-size: 0.9rem\">" +
                                                    "<td>" + obj.title + "</td>"  +
                                                    "<td>" + obj.type + "</td>" +
                                                    "<td>" + obj.date + "</td>" + 
                                                    "<td><a href=\"" + appBaseUrl + "show-edition/" + obj.hash + "\" target=\"_blank\"><i class=\"fad fa-search\"></i></a> </td>" + 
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
                createAlert('Lamento !','ocorreu um erro ao realizar a pesquisa.', 'error');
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
                confirmButton: "btn font-weight-bold btn-light-info",
            }
        }).then(function (result) {});
    });



    var dateIniEdition;
    var dateEndEdition;
    $("#btShowDateFilter").on("click", function(){
        Swal.fire({
            title: "Atenção!",
            html: "Informe a data inicial e final para realizar a pesquisa.<br>" +
                  "<label>Data Inicial:</label> <input type=\"text\" id=\"dateIniEdition\" class=\"swal2-input\"><br>" +
                  "<label>Data Final:</label> <input type=\"text\" id=\"dateEndEdition\" class=\"swal2-input\">",
            icon: "info",
            allowOutsideClick: false,
            showCancelButton: false,
            confirmButtonText: "Pesquisar",
            didOpen: () => {
                $('#dateIniEdition').datepicker({
                    dateFormat: 'dd/mm/yy', // Customize date format
                      onSelect: function(dateText) {
                          dateIniEdition = dateText;
                      }
                });
                $('#dateEndEdition').datepicker({
                    dateFormat: 'dd/mm/yy', 
                    onSelect: function(dateText) {
                        dateEndEdition = dateText;
                    }
                });
            },
            customClass: {
                confirmButton: "btn font-weight-bold btn-light-info",
            },
            preConfirm: () => {
                return document.getElementById('dateIniEdition').value + "|" + document.getElementById('dateEndEdition').value;

            }
        }).then((result) => {
          if (result.isConfirmed) {
             console.log('Selected Date:', result.value);
             searchEditions("DATE", dateIniEdition, dateEndEdition);
          }
        });
    });

});
</script>