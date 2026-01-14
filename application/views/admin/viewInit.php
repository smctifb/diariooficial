<?php
    __loadCMS("AccessLogCtrl");
    __loadCMS("Date");
    $date = new Date();
?>
<div class="d-flex flex-column-fluid">
    <div class="container">
        <div class="alert alert-secondary">
            Olá <strong><?php echo $this->session->person->name ?></strong>.<br>
            Seja bem vindo ao Sistema Administrativo do Diário Oficial da Prefeitura Municipal de Francisco Beltrão.<br>
            Você realizou seu login com nível de acesso de <?php echo getStringAccessLevel($this->session->person->level) ?>,   
            utilize o menu acima para iniciar sua navegação.
        </div>
        <?php
            if($user->getLevel() == \Entity\User::LEVEL_ADMINISTRATOR){ 
                echo '<div class="card card-custom">';
                if($user->getCertificateExpiration() != null){
                    if($user->getCertificateExpiration() >= new DateTime()){
                        echo '<div class="alert alert-success font-size-sm">';
                        echo  '   Seu certificado digital é válido até <strong> ' . $user->getCertificateExpiration()->format("d/m/Y") . '</strong><br><br>';
                        echo '   <em>Caso necessário, <a href="' .base_url("admin/Profile/Profile"). '" style="color: white;"><u>clique aqui</u></a> para acessar as configurações de seu perfil.<br>Selecione a opção "Certificado" e informe o novo arquivo.</em>';
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-warning  font-size-sm">';
                        echo  '   <strong>Atenção!</strong><br>';
                        echo  '   Seu certificado digital venceu em <strong> ' . $user->getCertificateExpiration()->format("d/m/Y") . '</strong><br><br>';
                        echo '   <em><a href="' .base_url("admin/Profile/Profile"). '">Clique aqui</a> para acessar as configurações de seu perfil.<br>Selecione a opção "Certificado" e informe o novo arquivo.</em>';
                        echo '</div>';
                    }  
                } else {
                    echo '<div class="alert alert-warning  font-size-sm">';
                    echo  '   <strong>Atenção!</strong><br>';
                    echo  '  Seu certificado digital não foi carregado.<br><br>';
                    echo '   <em><a href="' .base_url("admin/Profile/Profile"). '">Clique aqui</a> para acessar as configurações de seu perfil.<br>Selecione a opção "Certificado" e informe o arquivo que contém o certificado digital.</em>';
                    echo '</div>';
                }
                echo '</div>';
            }
        ?>
    </div>
</div>