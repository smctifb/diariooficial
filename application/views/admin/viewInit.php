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
    </div>
</div>