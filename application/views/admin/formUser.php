<?php
$visualize = false;
__loadCMS("CMSFunctions");
__loadCMS("GenericCtrl");
__loadCMS("EntityCtrl");
__loadCMS("AdministrativeUnitCtrl");

$functions = new CMSFunctions();
$userDepartmentCtrl = new GenericCtrl("UserDepartment");
$departmentCtrl = new GenericCtrl("Department");
$departments = $departmentCtrl->getAllObjects();
$userDepartments = [];
if (isset($id)) {
    $daoCtrl = new GenericCtrl($_local);
    $class = "Entity\\" . $_local;
    $instance = new $class();
    $value = $daoCtrl->getObjectFromCMS($id);
    if ($value instanceof $class) {
        $visualize = true;
    }
    $editMode = true;
    $userDepartments = $userDepartmentCtrl->getObjectByField("userId", $id);
} else{
    $visualize = true;
    $editMode = false;
}
?>
<!--begin::Entry-->
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container">
        <?php if ($visualize) { ?>
            <?php
            __loadCMS("CMSFormDefault");
            $form = new CMSFormDefault($CMSApp->getFields(), $_local, $id);
            ?>            
            <div class="alert alert-custom alert-white alert-shadow gutter-b" role="alert">
                <div class="alert-icon">
                    <span class="svg-icon svg-icon-warning svg-icon-2x">
                        <i class="fad fa-exclamation-triangle text-warning fa-2x"></i>
                    </span>
                </div>
                <div class="alert-text">
                    <h5 class="alert-heading text-danger">Atenção !</h5>
                    <p class="mb-0">Para garantir maior segurança e rastreabilidade das ações realizadas no sistema, o Cronos exige que todos os usuários sejam vinculados a uma pessoa física (Operador). </p>
                   <!-- <p class="mb-0">Cada Operador terá um nível de acesso específico e representará uma das seguintes categorias: <em> Administrador, Consocio, Órgão Publico e Fornecedor.</em></p>
                    <div class="border-bottom border-primary opacity-20 mt-2 mb-2"></div>
                    <p class="mb-0">Nossa arquitetura permite que um único Operador possua múltiplos Usuários (credenciais de acesso), cada um com níveis de acesso distintos.</p>-->
                </div>
            </div>
            <?php if(!$editMode){?>
                <form class="form" action="<?php echo base_url('Form')?>" id="formUser" method="POST" enctype="multipart/form-data">
                    <div class="alert alert-custom alert-notice alert-light-success mb-5" style="display: none">
                        <div class="alert-icon">
                            <i class="flaticon-like"></i>
                        </div>
                        <div class="alert-text">
                            A validação do seu formulário foi bem-sucedida!
                        </div>
                    </div>
                    <div class="alert alert-custom alert-notice alert-light-danger hide mb-5" style="display: none">
                        <div class="alert-icon">
                            <i class="flaticon-warning"></i>
                        </div>
                        <div class="alert-text">
                            Você tem alguns erros no formulário. Verifique abaixo para poder prosseguir.
                        </div>
                    </div>
                    <input type="hidden" name="_action" value="form" />
                    <input type="hidden" name="_id" id="_id" value="<?php echo (isset($id) ? $id : '0') ?>" />
                    <input type="hidden" name="_lc" value="<?php echo $_local ?>" />
                    <input type="hidden" name="_redirect" value="<?php echo $_redirect ?>" />
                    <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />
                    <input type="hidden" name="_base_url" id="_base_url" value="<?php echo base_url() ?>" />

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card card-custom gutter-b example example-compact">
                                <div class="card-header">
                                    <h3 class="card-title">Formulário para Criação de <?php echo $CMSMenu->getCurrentName(); ?></h3>
                                    <div class="card-toolbar">
                                        <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Retornar a Lista" alt="Retornar a Lista">
                                            <i class="fas fa-undo-alt"></i>
                                        </a>
                                    </div>
                                </div>
                                <!--begin::Form-->
                                <div class="card-body" id="<?php echo 'form-body-'.$_local ?>">
                                    <div class="form-row">
                                        <div class="row">         
                                        
                                            <div class="col-12">
                                                <div class="form-group " id="form-item-user-level" required >
                                                    <label for="state" class="form-control-label">
                                                        <strong>Nível do Usuário</strong>
                                                    </label>
                                                    <select class="form-control form-control-solid select2 user-level" id="user-level" name="userLevel"  required>
                                                        <option value="">Selecione</option>
                                                            <option value="<?php echo  Entity\User::LEVEL_ADMINISTRATOR ?>">Administrador/Editor</option>
                                                            <option value="<?php echo  Entity\User::LEVEL_AUTOR ?>">Autor</option>
                                                    </select>
                                                    <span class="form-text text-muted">Selecione o nível do usuário</span>
                                                </div>
                                            </div>

                                            <div class="col-8">
                                                <div class="form-group" id="form-item-person-agent" required>
                                                    <label for="user-level" class="form-control-label">
                                                        <strong>Operador</strong>
                                                    </label>
                                                    <select class="form-control form-control-solid select2-link-entity person-agent" id="person-agent" data-remote-placeholder="Busque por uma pessoa" data-remote-entity="Person" data-remote-fields="name,cpf" name="personAgent" required>
                                                        <option value="">Busque por CPF</option>
                                                    </select>
                                                    <span class="form-text text-muted">Selecione quem é o operador que será vinculada a este usuário</span>
                                                </div> 
                                            </div>

                                            <div class="col-4">
                                                <div class="form-group mt-8" >
                                                    <?php if($permission->getPermissionArea('Person', \Entity\Permission::PERMISSION_INSERT)){?>
                                                        <a href="<?php echo base_url('admin/Person/Form/')?>" target="_blank" class="btn font-weight-bolder btn-light-primary">
                                                            <i class="fad fa-plus"></i>Cadastrar 
                                                        </a>
                                                    <?php }?>
                                                </div> 
                                            </div>

                                            <div class="col-12">
                                                <div class="separator separator-solid my-7"></div>
                                            </div>
                                            <div class="col-12">
                                                <h3 class="text-dark font-weight-bold mb-10">Dados de Acesso</h3>
                                            </div>

                                            <div class="col-6">
                                                <div class="form-group" id="form-item-email">
                                                    <label for="email" class="form-control-label">
                                                        <strong>E-mail</strong>
                                                    </label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <i class="fad fa-envelope"></i>
                                                            </span>
                                                        </div>
                                                        <input name="email" id="email" type="mail" class="form-control" placeholder="Informe o e-mail" value="" autocomplete="off" required="">
                                                    </div>
                                                    <span class="form-text text-muted">Este e-email será usado como login para acesso ao sistema</span>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form-group" id="form-item-email">
                                                    <label for="email" class="form-control-label">
                                                        <strong>Confirme o E-mail</strong>
                                                    </label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <i class="fad fa-envelope"></i>
                                                            </span>
                                                        </div>
                                                        <input name="confirmEmail" id="confirmEmail" type="mail" class="form-control" placeholder="Informe o e-mail" value="" autocomplete="off" required="">
                                                    </div>
                                                    <span class="form-text text-muted">Confirme o e-email</span>
                                                </div>
                                            </div>

                                            <div class="col-6 grid-pass">
                                                <div class="form-group">
                                                    <label for="inputPassword">
                                                        <strong>Nova Senha</strong> 
                                                    </label>
                                                    
                                                    <div class="input-group ">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <i class="fad fa-lock"></i>
                                                            </span>
                                                        </div>
                                                        <input type="password" class="form-control" type="password" name="password" id="password" required="required" autocomplete="off" placeholder="Insira a nova senha.">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text toggle-password">
                                                                <i class="fad fa-eye-slash"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>             
                                            </div>
                                            
                                            <div class="col-6 grid-pass">
                                                <div class="form-group ">
                                                    <label for="inputPassword">
                                                        <strong> Confirme a Senha </strong> 
                                                    </label>
                                                    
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
<!--
                                            <div class="col-12">
                                                <div class="form-group row ">
                                                    <label class="col-3 col-form-label">Permitir que o próprio usuário defina sua senha</label>
                                                    <div class="col-2">
                                                        <span class="switch">
                                                            <label>
                                                                <input type="checkbox"  name="enablePassEmail"/>
                                                                <span></span>
                                                            </label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>  
                                                    -->
                                            <div class="col-12">
                                                <div class="separator separator-solid my-7"></div>
                                            </div>
                                            <div class="col-12">
                                                <h3 class="text-dark font-weight-bold">Orgão/Departamento</h3>
                                                <span class="form-text text-muted mb-10">Selecione os orgãos aos quais o usuário está vinculado</span>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group" id="form-item-email">
                                                    <div class="checkbox-list">
                                                        <?php
                                                            foreach($departments as $d){
                                                                echo "<label class=\"checkbox\"><input name=\"department[]\" type=\"checkbox\" value=\"" . $d->getId() . "\"/> <span></span> ". $d->getName(). " |&nbsp;<em class=\"text-primary\">" . ($d->getPower() == "L" ? "Poder Legislativo" : "Poder Executivo") . "</em></label>";
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="col-lg-12">
                            <div class="card card-custom gutter-b example example-compact">
                                <div class="card-footer text-right">
                                
                                    <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-link-danger font-weight-bold mr-4"><i class="fad fa-undo"></i> Cancelar</a>
                                
                                    <button type="submit" id="btSalve" class="btn btn-light-primary font-weight-bold"><i class="fad fa-check-circle"></i> Salvar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            <?php }else{ ?>
                <form class="form" action="<?php echo base_url('Form')?>" id="formUser" method="POST" enctype="multipart/form-data">
                    <div class="alert alert-custom alert-notice alert-light-success mb-5" style="display: none">
                        <div class="alert-icon">
                            <i class="flaticon-like"></i>
                        </div>
                        <div class="alert-text">
                            A validação do seu formulário foi bem-sucedida!
                        </div>
                    </div>
                    <div class="alert alert-custom alert-notice alert-light-danger hide mb-5" style="display: none">
                        <div class="alert-icon">
                            <i class="flaticon-warning"></i>
                        </div>
                        <div class="alert-text">
                            Você tem alguns erros no formulário. Verifique abaixo para poder prosseguir.
                        </div>
                    </div>
                    <input type="hidden" name="_action" value="form" />
                    <input type="hidden" name="_id" id="_id" value="<?php echo $id?>" />
                    <input type="hidden" name="_lc" value="<?php echo $_local ?>" />
                    <input type="hidden" name="_redirect" value="<?php echo $_redirect ?>" />
                    <input type="hidden" name="_timestamp" value="<?php echo $timestamp ?>" />
                    <input type="hidden" name="_base_url" id="_base_url" value="<?php echo base_url() ?>" />

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card card-custom gutter-b example example-compact">
                                <div class="card-header">
                                    <h3 class="card-title">Formulário Edição de <?php echo $CMSMenu->getCurrentName(); ?></h3>
                                    <div class="card-toolbar">
                                        <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Retornar a Lista" alt="Retornar a Lista">
                                            <i class="fas fa-undo-alt"></i>
                                        </a>
                                    </div>
                                </div>
                                <!--begin::Form-->
                                <div class="card-body" id="<?php echo 'form-body-'.$_local ?>">
                                    <div class="form-row">
                                        <div class="row">         
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label class="font-weight-bolder"> Nível</label>
                                                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $functions->getTypeUser($value->getLevel())?></p>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label class="font-weight-bolder">Representado por</label>
                                                    <p class="form-control-detail d-inline-block text-truncate"><?php echo $value->getPerson()->getName()?></p>
                                                </div>
                                            </div>
                                         

                                            <div class="col-6">
                                                <div class="form-group" id="form-item-email">
                                                    <label for="email" class="form-control-label">
                                                        <strong>E-mail</strong>
                                                    </label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <i class="fad fa-envelope"></i>
                                                            </span>
                                                        </div>
                                                        <input name="email" id="email" type="mail" class="form-control" placeholder="Informe o e-mail"  value="<?php echo  $value->getEmail()?>" autocomplete="off" required="">
                                                    </div>
                                                    <span class="form-text text-muted">Este e-email será usado como login para acesso ao sistema</span>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form-group" id="form-item-email">
                                                    <label for="email" class="form-control-label">
                                                        <strong>Confirme o E-mail</strong>
                                                    </label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <i class="fad fa-envelope"></i>
                                                            </span>
                                                        </div>
                                                        <input name="confirmEmail" id="confirmEmail" type="mail" class="form-control" placeholder="Informe o e-mail" value="<?php echo  $value->getEmail()?>" autocomplete="off" required="">
                                                    </div>
                                                    <span class="form-text text-muted">Confirme o e-email</span>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="separator separator-solid my-7"></div>
                                            </div>
                                            <div class="col-12">
                                                <h3 class="text-dark font-weight-bold">Orgão/Departamento</h3>
                                                <span class="form-text text-muted mb-10">Selecione os orgãos aos quais o usuário está vinculado</span>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group">
                                                    <div class="checkbox-list">
                                                        <?php
                                                            foreach($departments as $d){
                                                                $isChecked = false;
                                                                foreach($userDepartments as $ud){                                                        
                                                                    $isChecked = ($ud->getDepartment()->getId() == $d->getId() ? true : $isChecked);
                                                                }
                                                                echo "<label class=\"checkbox\"><input name=\"department[]\" type=\"checkbox\" value=\"" . $d->getId() . "\" " . ($isChecked ? "checked" : "") . "/> <span></span> ". $d->getName(). " |&nbsp;<em class=\"text-primary\">" . ($d->getPower() == "L" ? "Poder Legislativo" : "Poder Executivo") . "</em></label>";
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <?php echo $form->getHTMLUserPermissions(); ?>

                        <div class="col-lg-12">
                            <div class="card card-custom gutter-b example example-compact">
                                <div class="card-footer text-right">
                                
                                    <a href="<?php echo base_url('admin/' . $_local . '/List') ?>" class="btn btn-link-danger font-weight-bold mr-4"><i class="fad fa-undo"></i> Cancelar</a>
                                
                                    <button type="submit" id="btSalve" class="btn btn-light-primary font-weight-bold"><i class="fad fa-check-circle"></i> Salvar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                   
                </form>
            <?php } ?>    
            <style>
                .form-group .text-muted {
                    color: #ffa800 !important;
                    font-style: italic;
                }
                
            </style>
            <script src="<?php echo base_url('assets/js/userForm.js?v='.JS_VERSION.'') ?>"></script>
        <?php } else { ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-custom alert-light-danger fade show mb-5" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">
                            Você não possui autorização para editar esse Registro!
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <!--end::Container-->
</div>
<!--end::Entry-->