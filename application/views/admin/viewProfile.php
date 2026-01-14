<?php 
use Entity\Person;

__loadCMS("UserCtrl");

$userCtrl = new UserCtrl();
//$certificate = $userCtrl->getUserCertificate($this->session->userId);
$tab = $_GET['tab'] ?? "";

?>

<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <div class="d-flex flex-row">
            <!--begin::Aside-->
            <div class="flex-row-auto offcanvas-mobile w-250px w-xxl-350px" id="kt_profile_aside">
                <!--begin::Profile Card-->
                <div class="card card-custom card-stretch">
                    <!--begin::Body-->
                    <div class="card-body pt-4">
                        <!--begin::User-->
                        <div class="d-flex align-items-center mt-5">
                            <!--begin::Pic-->
                            <div class="flex-shrink-0 mr-4 mt-lg-0 mt-3">
                               
                                <div class="symbol symbol-lg-75 symbol-info">
                                    <span class="symbol-label font-size-h3 font-weight-boldest text-white"><?php echo getFirstAndLastNameInitials($this->session->person->name) ?></span>
                                </div>
                            </div>
                            <!--end::Pic-->
                            <!--begin::Title-->
                            <div class="d-flex flex-column">
                                <a href="<?php echo base_url('admin/Init')?>" class="text-dark font-weight-bold text-hover-primary font-size-lg mb-0"><?php echo $this->session->person->name ?></a>
                                <div class="navi mt-1 font-weight-bold">
                                    <span class="label label-light-primary font-weight-bold label-inline">
                                        <?php echo getStringAccessLevel($this->session->level) ?>
                                    </span>
                                </div>
                            </div>

                            <!--end::Title-->
                        </div>
                        <!--end::User-->
                        <!--begin::Contact-->
                        <div class="py-6">
                            <div class="d-flex flex-column mb-2">
                                <span class="font-weight-bold mr-2">Departamento/Orgão Vinculado</span>
                                <?php
                                    foreach($user->getUserDepartments() as $ud){
                                        echo "<span class=\"text-muted text-hover-success\">" . $ud->getDepartment()->getName() . "</span>";
                                    }
                                ?>
                                
                            </div>

                            <div class="separator separator-dashed mt-2 mb-5"></div>
                            
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold mr-2">Nome Usuário</span>
                                <span class="text-muted"><?php echo $user->getPerson()->getName(); ?></span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold mr-2">E-mail Institucional</span>
                                <span class="text-muted"><?php echo $user->getEmail();?></sp>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold mr-2">Telefone</span>
                                <span class="text-muted">
                                    <?php
                               
                                        echo formatPhone($user->getPerson()->getPhone());
                                    
                                    ?>
                                </span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold mr-2">CPF</span>
                                <span class="text-muted">
                                    <?php echo formatCpfCnpj($user->getPerson()->getCpf()) ?>
                                </span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold mr-2">Último Acesso</span>
                                <span class="text-muted">
                                    <?php echo $lastAccess->getDate()->format('d/m/Y') . ' - ' . $lastAccess->getTime()->format('H:i:s'); ?>
                                </span>
                            </div>

                            <div class="separator separator-dashed mt-5 mb-5"></div>
                        </div>
                        <!--end::Contact-->
                        <!--begin::Nav-->
                        <ul class="navi navi-bold navi-hover-success navi-active navi-link-rounded nav">
                            <h5 class="mb-5">
                                Menu
                            </h5>

                            <li class="navi-item mb-2">
                                <a class="navi-link py-4 nav-success <?php echo $tab == "categories" ? "" : "active" ?>" data-toggle="tab" href="#tab_1">
                                    <span class="navi-icon mr-2">
                                        <span class="svg-icon">
                                            <i class="fad fa-user-circle"></i>
                                        </span>
                                    </span>
                                    <span class="navi-text font-size-lg">Informações Pessoais</span>
                                </a>
                            </li>

                            <li class="navi-item mb-2">
                                <a class="navi-link py-4 nav-link" data-toggle="tab" href="#tab_3">
                                    <span class="navi-icon mr-2">
                                        <span class="svg-icon">
                                            <i class="fad fa-shield-check"></i>
                                        </span>
                                    </span>
                                    <span class="navi-text font-size-lg">Dados de Acesso</span>
                                </a>
                            </li>

                            <?php if($this->session->level == Entity\User::LEVEL_ADMINISTRATOR) { ?>
                                <li class="navi-item mb-2">
                                    <a class="navi-link py-4 nav-success nav-category <?php echo $tab == "certificates" ? "active" : "" ?>" data-toggle="tab" href="#tab_4">
                                        <span class="navi-icon mr-2">
                                            <span class="svg-icon">
                                                <i class="fad fa-certificate"></i>
                                            </span>
                                        </span>
                                        <span class="navi-text font-size-lg">Certificado</span>
                                    </a>
                                </li>
                            <?php } ?>

                            <li class="navi-item mb-2">
                                <a class="navi-link py-4 nav-link active" href="<?php echo base_url('logoff') ?>">
                                    <span class="navi-icon mr-2">
                                        <span class="svg-icon">
                                            <i class="fad fa-sign-out-alt text-danger"></i>
                                            <!--end::Svg Icon-->
                                        </span>
                                    </span>
                                    <span class="navi-text font-size-lg text-dark-75">Sair</span>
                                </a>
                            </li>


                        </ul>
                        <!--end::Nav-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Profile Card-->
            </div>
            <!--end::Aside-->
            <!--begin::Content-->
            <div class="flex-row-fluid ml-lg-8 tab-content">

                <div class="card card-custom tab-pane fade <?php echo $tab == "categories" ? "" : "active show" ?>"  id="tab_1" role="tabpanel">
                    <div class="card-header py-3">
                        <div class="card-title align-items-start flex-column">
                            <h3 class="card-label font-weight-bolder text-dark">Informações Pessoais</h3>
                            <span class="text-muted font-weight-bold font-size-sm mt-1">Atualize suas informações pessoais</span>
                        </div>
                    </div>
                    <form class="form" id="formProfile" action="<?php echo base_url('/ajax/submitFormFunction')?>" enctype="multipart/form-data">
                        <input type="hidden" name="_action" value="form" />
                        <input type="hidden" name="_lc" value="personData" />
                        <input type="hidden" name="_level" id="_level" value="<?php echo $this->session->level ?>" />
                        <!--begin::Body-->
                        <div class="card-body">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-row">
                                            <div class="form-group col-md-12" id="form-item-fantasy">
                                                <label for="fantasy" class="form-control-label">
                                                    <strong>Nome:</strong>
                                                </label>
                                                <input name="name" type="text" class="form-control" placeholder="O nome fantasia" value="<?php echo $user->getPerson()->getName()?>" required maxlength="100" autocomplete="off" minlength="4" />
                                                <span class="form-text text-muted">Informe o nome</span>
                                            </div>
                                           
                                            <div class="col-12">
                                                <div class="separator separator-solid my-7"></div>
                                            </div>
                                            <div class="col-12">
                                                <h3 class="text-dark font-weight-bold mb-10">Contato</h3>
                                            </div>
                                            <div class="form-group col-md-6" style="display: block" id="form-item-phone">
                                                <label for="phone" class="form-control-label">
                                                    <strong>Celular:</strong>
                                                </label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="fas fa-phone-alt"></i>
                                                        </span>
                                                    </div>
                                                    <input name="cellphone" id="cellphone" type="text" class="form-control phone" placeholder="Informe um número de telefone" value="<?php echo $user->getPerson()->getCellphone()?>" autocomplete="off" required inputmode="numeric" />
                                                  
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6" style="display: block" id="form-item-email">
                                                <label for="email" class="form-control-label">
                                                    <strong>Email:</strong>
                                                </label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="fas fa-envelope"></i>
                                                        </span>
                                                    </div>
                                                    <input name="email" type="mail" class="form-control" placeholder="Informe o e-mail" value="<?php echo $user->getPerson()->getEmail()?>" autocomplete="off" required />
                                                </div>
                                                <span class="form-text text-muted">Este e-email será usado para contato.</span>
                                            </div>
                                            <div class="col-12">
                                                <div class="separator separator-solid my-7"></div>
                                            </div>
                                            <div class="col-12">
                                                <h3 class="text-dark font-weight-bold mb-10">Endereço</h3>
                                            </div>
                                            <div class="form-group col-md-6" style="display: block" id="form-item-state" required>
                                                <label for="state" class="form-control-label">
                                                    <strong>Estado:</strong>
                                                    <span class="text-danger font-weight-bold"> *</span> 
                                                </label>
                                                <select class="form-control select2 state" id="state1" name="state" required>
                                                    <option value="">Selecione</option>
                                                    <option value="AC" <?php if ($user->getPerson()->getCity()->getUf() == "AC") echo "selected"; ?>>AC</option>
                                                    <option value="AL" <?php if ($user->getPerson()->getCity()->getUf() == "AL") echo "selected"; ?>>AL</option>
                                                    <option value="AM" <?php if ($user->getPerson()->getCity()->getUf() == "AM") echo "selected"; ?>>AM</option>
                                                    <option value="AP" <?php if ($user->getPerson()->getCity()->getUf() == "AP") echo "selected"; ?>>AP</option>
                                                    <option value="BA" <?php if ($user->getPerson()->getCity()->getUf() == "BA") echo "selected"; ?>>BA</option>
                                                    <option value="CE" <?php if ($user->getPerson()->getCity()->getUf() == "CE") echo "selected"; ?>>CE</option>
                                                    <option value="DF" <?php if ($user->getPerson()->getCity()->getUf() == "DF") echo "selected"; ?>>DF</option>
                                                    <option value="ES" <?php if ($user->getPerson()->getCity()->getUf() == "ES") echo "selected"; ?>>ES</option>
                                                    <option value="GO" <?php if ($user->getPerson()->getCity()->getUf() == "GO") echo "selected"; ?>>GO</option>
                                                    <option value="MA" <?php if ($user->getPerson()->getCity()->getUf() == "MA") echo "selected"; ?>>MA</option>
                                                    <option value="MG" <?php if ($user->getPerson()->getCity()->getUf() == "MG") echo "selected"; ?>>MG</option>
                                                    <option value="MS" <?php if ($user->getPerson()->getCity()->getUf() == "MS") echo "selected"; ?>>MS</option>
                                                    <option value="MT" <?php if ($user->getPerson()->getCity()->getUf() == "MT") echo "selected"; ?>>MT</option>
                                                    <option value="PA" <?php if ($user->getPerson()->getCity()->getUf() == "PA") echo "selected"; ?>>PA</option>
                                                    <option value="PB" <?php if ($user->getPerson()->getCity()->getUf() == "PB") echo "selected"; ?>>PB</option>
                                                    <option value="PE" <?php if ($user->getPerson()->getCity()->getUf() == "PE") echo "selected"; ?>>PE</option>
                                                    <option value="PI" <?php if ($user->getPerson()->getCity()->getUf() == "PI") echo "selected"; ?>>PI</option>
                                                    <option value="PR" <?php if ($user->getPerson()->getCity()->getUf() == "PR") echo "selected"; ?>>PR</option>
                                                    <option value="RJ" <?php if ($user->getPerson()->getCity()->getUf() == "RJ") echo "selected"; ?>>RJ</option>
                                                    <option value="RN" <?php if ($user->getPerson()->getCity()->getUf() == "RN") echo "selected"; ?>>RN</option>
                                                    <option value="RO" <?php if ($user->getPerson()->getCity()->getUf() == "RO") echo "selected"; ?>>RO</option>
                                                    <option value="RR" <?php if ($user->getPerson()->getCity()->getUf() == "RR") echo "selected"; ?>>RR</option>
                                                    <option value="RS" <?php if ($user->getPerson()->getCity()->getUf() == "RS") echo "selected"; ?>>RS</option>
                                                    <option value="SC" <?php if ($user->getPerson()->getCity()->getUf() == "SC") echo "selected"; ?>>SC</option>
                                                    <option value="SE" <?php if ($user->getPerson()->getCity()->getUf() == "SE") echo "selected"; ?>>SE</option>
                                                    <option value="SP" <?php if ($user->getPerson()->getCity()->getUf() == "SP") echo "selected"; ?>>SP</option>
                                                    <option value="TO" <?php if ($user->getPerson()->getCity()->getUf() == "TO") echo "selected"; ?>>TO</option>

                                                </select>
                                                <span class="form-text text-muted">Selecione o estado</span>
                                            </div>
                                            <div class="form-group col-md-6" style="display: block">
                                            <label for="city" class="form-control-label">
                                                <strong>Cidade:</strong>
                                                <span class="text-danger font-weight-bold"> *</span>
                                            </label>
                                            <select class="form-control select2 city" id="city" name="city" data-state-field="state1" required>
                                                <option selected value="<?php echo $user->getPerson()->getCity()->getId()?>"><?php echo $user->getPerson()->getCity()->getName()?></option>
                                            </select>
                                            <span class="form-text text-muted">
                                                <span class="form-text text-muted">Informe sua cidade</span>.
                                            </span>
                                           
                                            </div>
                                            <div class="form-group col-md-6" style="display: block" >
                                                <label for="street" class="form-control-label">
                                                    <strong>Rua:</strong><span class="text-danger font-weight-bold">*</span>
                                                </label>
                                                <input name="street"  type="text" class="form-control" placeholder="Informe o nome da rua" required value="<?php echo $user->getPerson()->getStreet() ?>" maxlength="120" autocomplete="off" minlength="4" />
                                            </div>
                                            <div class="form-group col-md-6" style="display: block">
                                                <label for="number" class="form-control-label">
                                                    <strong>Número:</strong>
                                                    <span class="text-danger font-weight-bold"> *</span>
                                                </label>
                                                <input name="number"  type="text" class="form-control" placeholder="Informe o número" required value="<?php echo $user->getPerson()->getNumber() ?>" autocomplete="off" />
                                            </div>
                                            <div class="form-group col-md-6" style="display: block" >
                                                <label for="neighborhood" class="form-control-label">
                                                    <strong> Bairro:</strong> 
                                                    <span class="text-danger font-weight-bold"> *</span> 
                                                </label>
                                                <input name="neighborhood"  type="text" class="form-control" placeholder="Informe o bairro" value="<?php echo $user->getPerson()->getNeighborhood() ?>" maxlength="25" autocomplete="off" minlength="4" />
                                            </div>
                                            <div class="form-group col-md-6" style="display: block">
                                                <label for="postalCode" class="form-control-label"><strong>CEP:</strong></label>
                                                <input name="postalCode" type="text" class="form-control postalCode" placeholder="Informe o CEP" value="<?php echo $user->getPerson()->getPostalCode() ?>" maxlength="10" autocomplete="off" minlength="10" />
                                            </div>
                                            <div class="form-group col-md-6" style="display: block">
                                                <label for="complement" class="form-control-label">Complemento:</label>
                                                <input name="complement"  type="text" class="form-control" placeholder="informe o complemento" value="<?php echo $user->getPerson()->getComplement() ?>" autocomplete="off" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="separator separator-dashed my-5"></div>
                            <div class="form-group row">
                                <div class="col-lg-12 col-xl-12 text-right">
                                    <button class="btnSalvarGeral btn btn-primary mr-2" type="submit"><i class="fad fa-check-circle"></i>  Salvar</button>
                                </div>
                            </div>
                        </div>
                        <!--end::Body-->
                    </form>
                </div>


                
              
                <div class="card card-custom tab-pane fade" id="tab_3" role="tabpanel">
                    <!--begin::Header-->
                    <div class="card-header py-3">
                        <div class="card-title align-items-start flex-column">
                            <h3 class="card-label font-weight-bolder text-dark">Editar Senha</h3>
                            <span class="text-muted font-weight-bold font-size-sm mt-1">Altere a senha da acesso da sua conta</span>
                        </div>
                    </div>
                    <!--end::Header-->
                    <!--begin::Form-->
                    <form class="form" id="formPassword" action="<?php echo base_url('/ajax/submitFormFunction')?>" method="POST"  enctype="multipart/form-data">
                        <input type="hidden" name="_action" value="form" />
                        <input type="hidden" name="_lc" value="changePassword" />
                        <div class="card-body">
                            <!--begin::Alert-->
                            <div class="alert alert-custom alert-light-danger fade show mb-10" role="alert">
                                <div class="alert-icon">
                                    <span class="svg-icon svg-icon-3x svg-icon-danger">
                                        <i class="fad fa-exclamation-circle text-danger"></i>
                                    </span>
                                </div>
                                <div class="alert-text font-weight-bold">
                                    A senha deve conter, no mínimo, 6 (seis) caracteres, sendo composta por letras (maiúsculas e minúsculas), além números e caracteres especiais. Fica claro e entendido que sua senha é pessoal e intransferível e que você é integralmente responsável por manter a confidencialidade da senha e da identificação (e-mail), bem como por todas as atividades que ocorram sob sua senha e/ou identificação.
                                </div>
                                <div class="alert-close">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">
                                            <i class="ki ki-close"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="inputPassword">Senha Atual</label>
                                        
                                        <div class="input-group ">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="fad fa-lock"></i>
                                                </span>
                                            </div>
                                            <input type="password" class="form-control" type="password" name="currentPassword" id="currentPassword" required="required" autocomplete="off" placeholder="Insira a nova senha.">
                                            <div class="input-group-append">
                                                <span class="input-group-text toggle-password">
                                                    <i class="fad fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="inputPassword">Nova Senha</label>
                                        
                                        <div class="input-group ">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="fad fa-lock"></i>
                                                </span>
                                            </div>
                                            <input type="password" class="form-control" type="password" name="newPassword" id="newPassword" required="required" autocomplete="off" placeholder="Insira a nova senha.">
                                            <div class="input-group-append">
                                                <span class="input-group-text toggle-password">
                                                    <i class="fad fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="inputPassword">Confirme a Senha</label>
                                        
                                        <div class="input-group ">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="fad fa-lock"></i>
                                                </span>
                                            </div>
                                            <input type="password" class="form-control" name="confirmPassword" id="confirmPassword" required="required" autocomplete="off" placeholder="Confirme a nova senha.">
                                            <div class="input-group-append">
                                                <span class="input-group-text toggle-password">
                                                    <i class="fad fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="separator separator-dashed my-5"></div>
                            <div class="form-group row">
                                <div class="col-lg-12 col-xl-12 text-right">
                                    <button type="submit" id="btnSavePassword" class="btn btn-primary mr-2"> <i class="fad fa-check-circle"></i> Salvar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>
                
                <div class="card card-custom tab-pane fade <?php echo $tab == "certificate" ? "active show" : "" ?>" id="tab_4" role="tabpanel">
                    <?php 
                        if($user->getCertificateExpiration() != null){
                            if($user->getCertificateExpiration() >= new DateTime()){
                                echo '<div class="alert alert-success font-size-sm">';
                                echo  '   Seu certificado digital é válido até <strong> ' . $user->getCertificateExpiration()->format("d/m/Y") . '</strong><br>';
                                echo '   <em>Caso necessário, utilize o formulário abaixo para atualizá-lo.</em>';
                                echo '</div>';
                            } else {
                                echo '<div class="alert alert-danger  font-size-sm">';
                                echo  '   Seu certificado digital venceu em <strong> ' . $user->getCertificateExpiration()->format("d/m/Y") . '</strong><br>';
                                echo '   <em>Utilize o formulário abaixo para atualizá-lo.</em>';
                                echo '</div>';
                            }  
                        } else {
                            echo '<div class="alert alert-warning  font-size-sm">';
                            echo  '  Seu certificado digital não foi carregado.<br>';
                            echo '   <em>Utilize o formulário abaixo para atualizá-lo.</em>';
                            echo '</div>';
                        }
                    ?>
                <div class="card-header py-3">
                        <div class="card-title align-items-start flex-column">
                            <h3 class="card-label font-weight-bolder text-dark">Certificado</h3>
                            <span class="text-muted font-weight-bold font-size-sm mt-1">Selecione o arquivo do certificado digital. </span>
                        </div>
                    </div>
                    <form class="form" id="formCertificate" action="<?php echo base_url('/ajax/submitFormFunction')?>" method="POST"  enctype="multipart/form-data">
                        <input type="hidden" name="_action" value="form" />
                        <input type="hidden" name="_lc" value="updateCertificate" />
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="certificate"><strong>Arquivo:</strong></label>
                                        <input type="file" class="form-control" id="certificateFile" name="certificateFile"/>
                                        <span class="form-text text-muted">Selecione o arquivo do certificado digital</span>
                                    </div>
                                         <div class="form-group">
                                        <label for="password"><strong>Senha:</strong></label>
                                        <input type="password" class="form-control" id="certificatePassword" name="certificatePassword"/>
                                        <span class="form-text text-muted">Informe a senha do certificado digital.</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- TODO::Implementar Método de salvar as categorias -->
                            <div class="separator separator-dashed my-5"></div>
                            <div class="form-group row">
                                <div class="col-lg-12 col-xl-12 text-right">
                                    <button type="submit" id="btSaveCertificate" class="btn btn-primary mr-2"> <i class="fad fa-check-circle"></i> Salvar</button>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>

            </div>
            <!--end::Content-->
        </div>
    </div>
    <!--end::Container-->
</div>

<script src="<?php echo base_url('assets/js/perfil.js?v='.JS_VERSION.'') ?>"></script>