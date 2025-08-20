<form role="form" id="formDefault" action="<?php echo base_url('save/supplier')?>" method="POST">
  <div class="card-body">
    <div class="row">
      <div class="col-lg-12 ">
        <h4 class="display-4 mb-0">Cadastro</h4>
        <small class="mt-0 text-muted">Fornecedor</small>
        
        <hr class="line-primary mt-2">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo  base_url('cadastro')?>">Cadastro</a></li>
            <li class="breadcrumb-item active" aria-current="page">Fornecedor</li>
          </ol>
        </nav>
      </div>
    </div>

   

    <div class="row">
      <div class="col-md-12">
        <div class="form-group">
          <label>Ramo de atividade</label>
          <select class="form-control select2" id="activity" name="activity[id]" required>
            <option value="">Selecione</option>
            <?php foreach($activities as $activity){ ?>
              <option value="<?php echo $activity->getId()?>"><?php echo $activity->getName();?></option>
            <?php } ?>
          </select>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="form-group">
          <label>Razão social</label>
          <input name="name" id="name" type="text" class="form-control" placeholder="Razão social" value="" maxlength="120" autocomplete="off" minlength="4" required />
        </div>
      </div>
    
    </div> 

    <div class="row">
      <div class="col-md-6 ">
        <div class="form-group">
          <label>Nome fantasia</label>
          <input name="fantasy" id="fantasy" type="text" class="form-control" placeholder="Nome Fantasia" value="" maxlength="120" autocomplete="off" minlength="4" required/>
        </div>
      </div>
      <div class="col-md-6 pl-2">
        <div class="form-group">
          <label>CNPJ</label>
          <input name="documents[cnpj]" id="cnpj" type="text" class="form-control cnpj" placeholder="Digite seu CNPJ" value="" maxlength="14" autocomplete="off" minlength="14" required />
        </div>
      </div>
     
    </div>

    <div class="row">
      <div class="col-md-12 mb-2 mt-4">
        <h5 class="display-5"><i class="fad fa-user"></i> Dados do Responsável</h5>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label>Nome</label>
          <input name="responsible[name]" id="responsible" type="text" class="form-control" placeholder="Nome completo" value="" maxlength="120" autocomplete="off" minlength="4" required />
        </div>
      </div>
      <div class="col-md-6 pl-2">
        <div class="form-group">
          <label>CPF</label>
          <input name="responsible[cpf]" id="cpf" type="text" class="form-control cpf" placeholder="Digite seu CPF" value="" maxlength="11" autocomplete="off" minlength="11" required />
        </div>
      </div>
    </div>

    
    <div class="row">
      <div class="col-md-12 mb-2 mt-4">
        <h5 class="display-5"><i class="fad fa-phone-alt"></i> Contato </h5>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label >Telefone</label>
          <input class="form-control phone " name="contact[phone]" id="phone" type="text" required/>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label>E-mail</label>
          <input class="form-control" name="contact[email]" id="email" type="mail" required />
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12 mb-2 mt-4">
        <h5 class="display-5"><i class="fad fa-map-marked-alt"></i> Endereço</h5>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3">
        <div class="form-group">
          <label>Estado</label>
          <select class="form-control select2" name="address[state]" id="state" required>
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

      <div class="col-md-5">
        <div class="form-group">
          <label>Cidade</label>
          <select class="form-control" name="address[city][id]" id="city"  required>
            <option value="">Selecione a cidade</option>
          </select>  

        </div>
      </div>
      <div class="col-md-4">
        <div class="form-group">
          <label>Logradouro</label>
          <input class="form-control"  name="address[street]" id="street" type="text" required/>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-4">
        <div class="form-group">
          <label>Número</label>
          <input class="form-control" name="address[number]" id="number" type="text" required />
        </div>
      </div>
      <div class="col-md-4">
        <div class="form-group">
          <label>CEP</label>
          <input class="form-control cep"  name="address[postalCode]" id="postalCode" type="text"  />
        </div>
      </div>
      <div class="col-md-4">
        <div class="form-group">
          <label>Bairro</label>
          <input class="form-control"  name="address[neighborhood]" id="neighborhood" type="text" required />
        </div>
      </div>
    </div>    

    <div class="row">
      <div class="col-md-12">
        <div class="form-group">
          <label>Complemento</label>
          <input class="form-control"  name="address[complement]" id="complement" type="text"  />
        </div>
      </div>
    </div>  

    <div class="row">
      <div class="col-md-12 mb-2 mt-4">
        <h5 class="display-5"><i class="fad fa-shield-check"></i> Segurança</h5>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label>E-mail</label>
          <input name="user[email]" id="user-email" type="mail" class="form-control" placeholder="Informe o e-mail" value="" autocomplete="off" required="">
          <small class="form-text text-muted">Este e-mail será usado como seu login no sistema.</small>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label>Confirme o e-mail</label>
          <input name="user[confirmEmail]" id="confirmEmail" type="mail" class="form-control" placeholder="Informe o e-mail" value="" autocomplete="off" required=""> 
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label>Senha</label>
          <input name="user[password]" class="form-control" type="password" id="password"  required />
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label>Confirme a senha</label>
          <input class="form-control" name="confirmPassword" id="confirmPassword" type="password" required />
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12 text-right mt-4">
        <button type="submit" class="btn btn-primary pull-right"><i class="fad fa-check-circle"></i> Cadastrar </button>
      </div>
    </div>
    
  </div>
</form>
