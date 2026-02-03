<?php

  if(isset($_POST["cadastro_cliente"])){
    if($_POST["inputNome"] AND $_POST["inputCpf"] AND $_POST["inputEmail"] AND
       $_POST["inputEndereco"] AND $_POST["inputSite"] AND $_POST["inputTelefone"] != ""){

      $email = $_POST["inputEmail"];
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          ?>
          <script>
              alert("E-mail inválido. Verifique o formato antes de enviar.");
          </script>
          <?php
      } else {
        $cadastro = executasql("INSERT INTO clientes(nome, cpf, email, endereco, site, telefone) VALUES
                                ('".$_POST["inputNome"]."','".$_POST["inputCpf"]."',
                                '".$_POST["inputEmail"]."', '".$_POST["inputEndereco"]."',
                                '".$_POST["inputSite"]."', '".$_POST["inputTelefone"]."')");
                                gravalog("cadastro de cliente ".$_POST["inputNome"]);
                                ?>
                                  <script>
                                      alert("Cadastro efetuado com sucesso");
                                  </script>
                                <?php
      }
      }
  }
 ?>
<form method="post">
  <div class="form-row">
    <div class="form-group col-md-8">
      <label><strong>Nome</strong></label>
      <input maxlength="200" type="text" id="inputNome" name="inputNome" class="form-control" placeholder="Nome">
    </div>
    <div class="form-group col-md-4">
      <label><strong>CPF</strong></label>
      <input maxlength="14" type="text" id="inputCpf" name="inputCpf" onkeydown="javascript: fMasc( this, mCPF );" class="form-control" placeholder="CPF">
    </div>
  </div>
  <div class="form-group">
    <label><strong>E-mail</strong></label>
    <input maxlength="60" type="email" id="inputEmail" class="form-control" name="inputEmail" placeholder="E-mail">
  </div>
  <div class="form-group">
    <label><strong>Endereço</strong></label>
    <input type="text" class="form-control" id="inputEndereco" maxlength="400" name="inputEndereco" placeholder="Endereço"/>
  </div>
  <div class="form-row">
    <div class="form-group col-md-8">
      <label><strong>Site</strong></label>
      <input maxlength="200" type="text" id="inputSite" class="form-control" name="inputSite" placeholder="Site">
    </div>
    <div class="form-group col-md-4">
      <label><strong>Telefone</strong></label>
      <input maxlength="14" type="text" id="inputTelefone" onkeydown="javascript: fMasc( this, mTel );" class="form-control" onkeydown="javascript: fMasc( this, mTel );" name="inputTelefone" placeholder="Telefone">
    </div>
  </div>
  <input type="submit" name="cadastro_cliente" class="btn btn-primary" onclick="return cliente_cadastro()" value="Cadastrar">
</form>
