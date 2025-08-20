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
      <h2 class="text-center"; style="color: white">Atualização Cadastral</h2>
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
              <div class="col-lg-12 text-center">
                <img src="<?php echo base_url() ?>assets/img/logo.png"/>
                <h4 class="text-center">Formulário para atualização cadastral dos servidores <br>da Prefeitura Municipal de Francisco Beltrão</h4>
              </div>
              <div class="col-lg-12">

              <form role="form" id="formRH" enctype="multipart/form-data" action="<?php echo base_url('save-form')?>" method="POST">
              <input type="hidden" name="area" value="rh-update"/>
              <input type="hidden" name="formId" value="1"/>    
              <input type="hidden" name="dependentCounter" id="dependentCounter" value="0"/>   
              <div class="card-body">
                    <div class="row">
                      <div class="col-lg-12 ">
                        <h4 class="display-4 mb-0">Dados Pessoais</h4>
                        <small class="mt-0 text-muted">Informe seus dados pessoais</small>
                        
                        <hr class="line-primary mt-2">
                      </div>
                    </div>

                  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Nome Completo</label>
                          <input name="name" id="name" type="text" class="form-control" placeholder="Nome Completo" value="" maxlength="150" autocomplete="off" minlength="4" required />
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                      <div class="form-group">
                          <label>CPF</label>
                          <input name="cpf" id="cpf" type="text" class="form-control cpf" placeholder="Digite seu CPF" value="" maxlength="14" autocomplete="off" minlength="11" required />
                        </div>
                      </div>
                    </div> 


                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Rg</label>
                          <input name="rg" id="rg" type="text" class="form-control" placeholder="Número RG" value="" maxlength="150" autocomplete="off" minlength="4" required />
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                        <div class="form-group">
                          <label>Data de Emissão do RG</label>
                          <input name="rgDate" id="rgDate" type="text" class="form-control dateBr" placeholder="Data de Emissão do RG" value="" autocomplete="off" required/>
                        </div>
                      </div>
                    </div> 

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Número da Carteira de Trabalho (CTPS)</label>
                          <input name="ctps" id="ctps" type="text" class="form-control" placeholder="Número da CTPS" value="" maxlength="150" autocomplete="off" minlength="4" required />
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                        <div class="form-group">
                          <label>Data de Emissão da CTPS</label>
                          <input name="ctpsDate" id="ctpsDate" type="text" class="form-control dateBr" placeholder="Data de Emissão da CTPS" value="" autocomplete="off" required/>
                        </div>
                      </div>
                    </div> 

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Estado Civil</label>
                          <select class="form-control" name="maritalStatus" id="maritalStatus" required>
                            <option value="">Selecione o estado civil</option>
                            <option value="Casado(a)">Casado(a)</option>
                            <option value="Solteiro(a)">Solteiro(a)</option>
                            <option value="Separado(a)">Separado(a)</option>
                            <option value="Divorciado(a)">Divorciado(a)</option>
                            <option value="União Estável">União Estável</option>
                            <option value="Viúvo(a)">Viúvo(a)</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                      <div class="form-group">
                          <label>Raça/Cor</label>
                          <select class="form-control" name="race" id="race" required>
                            <option value="">Selecione a Raça/Cor</option>
                            <option value="Preto">Preto</option>
                            <option value="Pardo">Pardo</option>
                            <option value="Branco">Branco</option>
                            <option value="Indígena">Indígena</option>
                            <option value="Amarelo">Amarelo</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>Documento</label>
                            <input class="form-control" name="file" id="file" type="file"  required/>
                            <small class="form-text text-muted">Selecione um documento com foto, contendo o número do RG e CPF</small>
                          </div>
                        </div>
                      </div>


                    <div id="divConsort" style="display: none">
                      <div class="row mt-4">
                        <div class="col-lg-12 ">
                          <h4 class="display-4 mb-0">Conjuge</h4>
                          <small class="mt-0 text-muted">Informe os dados do conjugê</small>
                          <hr class="line-primary mt-2">
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>Nome do Conjuge</label>
                            <input name="consortName" id="consortName" type="text" class="form-control" placeholder="Conjuge" value="" maxlength="150" autocomplete="off" minlength="4"/>
                          </div>
                        </div>
                        <div class="col-md-6 pl-2">
                          <div class="form-group">
                            <label>CPF</label>
                            <input name="consortCpf" id="consortCpf" type="text" class="form-control cpf" placeholder="CPF do Conjuge" value="" maxlength="14" autocomplete="off" minlength="11" />
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>Nascimento do Conjuge</label>
                            <input name="consortBirthDate" id="consortBirthDate" type="text" class="form-control dateBr" placeholder="Nascimento do Conjuge" value="" maxlength="120" autocomplete="off" minlength="4"/>
                          </div>
                        </div>
                      </div>

                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label>Documento</label>
                            <input class="form-control" name="consortFile" id="consortFile" type="file"  />
                            <small class="form-text text-muted">Selecione a certidão de casamento ou documento de união estável.<br>Preferencialmente em formato PDF</small>
                          </div>
                        </div>
                      </div> 
                    </div>  

                    <div class="row mt-4">
                      <div class="col-lg-12 ">
                        <h4 class="display-4 mb-0">Trabalho</h4>
                        <small class="mt-0 text-muted">Informe o seu cargo atual e local de trabalho.</small>
                        <hr class="line-primary mt-2">
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Cargo</label>
                          <input name="role" id="role" type="text" class="form-control" placeholder="Cargo" value="" maxlength="150" autocomplete="off" required/>
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                        <div class="form-group">
                          <label>Local de trabalho / Secretaria</label>
                          <input name="workplace" id="workplace" type="text" class="form-control" placeholder="Local de Trabalho" value="" maxlength="200" autocomplete="off" required />
                        </div>
                      </div>
                    </div>


    
                    <div class="row mt-4">
                      <div class="col-lg-12 ">
                        <h4 class="display-4 mb-0">Endereço/Contato</h4>
                        <small class="mt-0 text-muted">Informe seu endereço e dados para contato</small>
                        <hr class="line-primary mt-2">
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Rua</label>
                          <input name="street" id="street" type="text" class="form-control" placeholder="Rua" value="" maxlength="180" autocomplete="off" required />
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                        <div class="form-group">
                          <label>Número</label>
                          <input name="number" id="number" type="text" class="form-control" placeholder="Número" value="" maxlength="20" autocomplete="off"/>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Bairro</label>
                          <input name="neighborhood" id="neighborhood" type="text" class="form-control" placeholder="Bairro" value="" maxlength="150" autocomplete="off" required />
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                        <div class="form-group">
                          <label>Complemento</label>
                          <input name="complement" id="complement" type="text" class="form-control" placeholder="Complemento" value="" maxlength="150" autocomplete="off" />
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Cidade</label>
                          <input name="city" id="city" type="text" class="form-control" placeholder="Cidade" value="" maxlength="150" autocomplete="off" required />
                        </div>
                      </div>
                      <div class="col-md-3 pl-2">
                        <div class="form-group">
                          <label>UF</label>
                          <select class="form-control" name="state" id="state" required>
                            <option value="">Selecione o Estado</option>
                            <option value="AC">Acre</option>
                            <option value="AL">Alagoas</option>
                            <option value="AP">Amapá</option>
                            <option value="AM">Amazonas</option>
                            <option value="BA">Bahia</option>
                            <option value="CE">Ceará</option>
                            <option value="DF">Distrito Federal</option>
                            <option value="ES">Espírito Santo</option>
                            <option value="GO">Goiás</option>
                            <option value="MA">Maranhão</option>
                            <option value="MT">Mato Grosso</option>
                            <option value="MS">Mato Grosso do Sul</option>
                            <option value="MG">Minas Gerais</option>
                            <option value="PA">Pará</option>
                            <option value="PB">Paraíba</option>
                            <option value="PR">Paraná</option>
                            <option value="PE">Pernambuco</option>
                            <option value="PI">Piauí</option>
                            <option value="RJ">Rio de Janeiro</option>
                            <option value="RN">Rio Grande do Norte</option>
                            <option value="RS">Rio Grande do Sul</option>
                            <option value="RO">Rondônia</option>
                            <option value="RR">Roraima</option>
                            <option value="SC">Santa Catarina</option>
                            <option value="SP">São Paulo</option>
                            <option value="SE">Sergipe</option>
                            <option value="TO">Tocantins</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3 pl-2">
                        <div class="form-group">
                          <label>Cep</label>
                          <input name="postalCode" id="postalCode" type="text" class="form-control" placeholder="CEP" value="" maxlength="10" autocomplete="off"/>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label >Telefone</label>
                          <input class="form-control phone" name="phone" id="phone" type="text" required/>
                        </div>
                      </div>
                      <div class="col-md-6 pl-2">
                        <div class="form-group">
                          <label>E-mail</label>
                          <input class="form-control" name="email" id="email" type="mail" required />
                        </div>
                      </div>
                    </div>

                    <div class="row mt-4">
                      <div class="col-lg-12 ">
                        <h4 class="display-4 mb-0">Dependentes</h4>
                        <small class="mt-0 text-muted">Clique em adicionar para exibir o formulário de cadastro de dependentes.</small>
                        <hr class="line-primary mt-2">
                        <div class="col-md-12 mt-4">
                          <a href="javascript:;" class="btn btn-default" id="btAddDependent"><i class="fad fa-check-circle"></i> Adicionar dependente</a>
                        </div>
                      </div>
                    </div>
                    <div id="dependents-list"></div>

                    <div class="row mt-6">
                      <div class="col-md-6">
                        <div class="g-recaptcha" data-sitekey="6LdNyxoqAAAAAJkSDCEGGNBp2my3qgYv-r31WJfq" ></div>        
                      </div>
                      <div class="col-md-6 text-right mt-4">
                        <button type="submit" class="btn btn-primary pull-right"><i class="fad fa-check-circle"></i> Enviar </button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php //include 'mod_footer.php'?>
  
  </div>
  <!--   Core JS Files   -->
  <?php include 'mod_script.php' ?>

</body>

</html>
<script>
$(document).ready(function() {
    $("#cpf").mask("000.000.000-00");
    $("#phone").mask("(00) 0000-00000");
    $("#postalCode").mask("00.000-000");
    $("#birthDate").mask("00/00/0000");
    $("#rgDate").mask("00/00/0000");
    $("#ctpsDate").mask("00/00/0000");
    $("#consortBirthDate").mask("00/00/0000");
    $("#consortCpf").mask("000.000.000-00");
    var counter = 0;
    $("#btAddDependent").on("click", function(){
        counter++;
        var html = ""+
        "<div id=\"divDependent" + counter + "\">" +
          "<div class=\"row mt-4\">" +
            "<div class=\"col-md-8 mb-2 mt-4\">" +
              "<h5 class=\"display-5\"><i class=\"fad fa-user\"></i> Dependente " + (counter < 10 ? "0" : "") + counter + " </h5>" +
            "</div>" +
            "<div class=\"col-md-4 mb-2 mt-4 text-right\">" +
              "<button type=\"button\" class=\"btn btn-danger\" value=\"divDependent" + counter + "\" id=\"removeDependent" + counter + "\"><i class=\"fas fa-times\"></i> Remover</button>" +
            "</div>" +
          "</div>" +
          "<div class=\"row\">" +
              "<div class=\"col-md-6\">" +
                "<div class=\"form-group\">" +
                  "<label>Grau de Parentesco</label>" +
                  "<select class=\"form-control select2\" name=\"dependentRelationship" + counter + "\" id=\"dependentRelationship" + counter + "\" required>" +
                    "<option value=\"\">Selecione o Grau de Parentesco</option>" +
                    "<option value=\"Filho menor\">Filho menor</option>" +
                    "<option value=\"Filho maior com deficiência\">Filho maior com deficiência</option>" +
                    "<option value=\"Pai/Mãe com dependência econômica\">Pai/Mãe com dependência econômica</option>" +
                  "</select>" +
                "</div>" +
              "</div>" +
              "<div class=\"col-md-6\">" +
                "<div class=\"form-group\">" +
                  "<label>Nome</label>" +
                  "<input class=\"form-control\" name=\"dependentName" + counter + "\" id=\"dependentName" + counter + "\" type=\"text\" required/>" +
                "</div>" +
              "</div>" +
            "</div>"+
            "<div class=\"row\">" +
              "<div class=\"col-md-6\">" +
                "<div class=\"form-group\">" +
                  "<label>CPF</label>" +
                  "<input class=\"form-control cpf\" name=\"dependentCpf" + counter + "\" id=\"dependentCpf" + counter + "\" type=\"text\" required/>" +
                "</div>" +
              "</div>" +
              "<div class=\"col-md-6\">" +
                "<div class=\"form-group\">" +
                  "<label>Data de Nascimento</label>" +
                  "<input class=\"form-control dateBr\" name=\"dependentBirthDate" + counter + "\" id=\"dependentBirthDate" + counter + "\" type=\"text\" required/>" +
                "</div>" +
              "</div>" +
            "</div>" +
            "<div class=\"row\">" +
              "<div class=\"col-md-6\">" +
                "<div class=\"form-group\">" +
                  "<label>Documento</label>" +
                  "<input class=\"form-control\" name=\"dependentFile" + counter + "\" id=\"dependentFile" + counter + "\" type=\"file\" required/>" +
                  "<small class=\"form-text text-muted\">Anexe a certidão de nascimento deste dependente.<br>Preferencialmente em formato PDF.</small>" +
                "</div>" +
              "</div>" +
            "</div>";
        $("#dependents-list").append(html);
        $(".dateBr").mask("00/00/0000");
        $(".cpf").mask("000.000.000-00");
        $("#dependentCounter").val(counter);

        $("#removeDependent" + counter).on("click", function(){
          var id = $(this).val();
          $("#" + id).remove();
          counter = counter-1;
          $("#dependentCounter").val(counter);
        });
    });


    $("#maritalStatus").on("change", function(){
      if($(this).val() == "Casado(a)" || $(this).val() == "União Estável"){
        $("#divConsort").show();
        $("#consortName").attr("required", true);
        $("#consortCpf").attr("required", true);
        $("#consortBirthDate").attr("required", true);
        $("#consortFile").attr("required", true);
      } else {
        $("#divConsort").hide();
        $("#consortName").attr("required", false);
        $("#consortCpf").attr("required", false);
        $("#consortBirthDate").attr("required", false);
        $("#consortFile").attr("required", false);
      }
    });
   
});
</script>