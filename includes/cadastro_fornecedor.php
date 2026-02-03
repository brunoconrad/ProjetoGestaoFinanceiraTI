<?php

  if(isset($_POST["cadastro_fornecedor"])){
    if($_POST["inputNome"] AND $_POST["inputCnpj"] AND $_POST["inputEmail"] AND
    $_POST["inputEndereco"] AND $_POST["inputSite"] AND $_POST["inputTelefone"] != ""){

      $email = $_POST["inputEmail"];
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        ?>
        <script>
            alert("E-mail inválido. Verifique o formato antes de enviar.");
        </script>
        <?php
      } else {
      $cadastro = executasql("INSERT INTO fornecedores(nome, cnpj, email, endereco, site, telefone) VALUES
      ('".$_POST["inputNome"]."','".$_POST["inputCnpj"]."', '".$_POST["inputEmail"]."',
        '".$_POST["inputEndereco"]."', '".$_POST["inputSite"]."', '".$_POST["inputTelefone"]."')");
        gravalog("cadastro de fornecedor ".$_POST["inputNome"]);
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
      <input maxlength="200" type="text" name="inputNome" id="inputNome" class="form-control" placeholder="Nome">
    </div>
    <div class="form-group col-md-4">
      <label><strong>CPF/CNPJ</strong></label>
      <input maxlength="18" type="text" name="inputCnpj" id="inputCnpj" onkeydown="javascript: fMasc( this, mCNPJ );" class="form-control" placeholder="CPF/CNPJ">
    </div>
  </div>
  <div class="form-group">
    <label><strong>E-mail</strong></label>
    <input maxlength="60" type="email" class="form-control" id="inputEmail" name="inputEmail" placeholder="E-mail">
  </div>
  <div class="form-group">
    <label><strong>Endereço</strong></label>
    <input type="text" class="form-control" maxlength="400" id="inputEndereco" name="inputEndereco" placeholder="Endereço"/>
  </div>
  <div class="form-row">
    <div class="form-group col-md-8">
      <label><strong>Site</strong></label>
      <input maxlength="200" type="text" class="form-control" id="inputSite" name="inputSite" placeholder="Site">
    </div>
    <div class="form-group col-md-4">
      <label><strong>Telefone</strong></label>
      <input maxlength="14" type="text" class="form-control" id="inputTelefone" onkeydown="javascript: fMasc( this, mTel );"  name="inputTelefone" placeholder="Telefone">
    </div>
  </div>
  <input type="submit" name="cadastro_fornecedor" class="btn btn-primary" onclick="return fornecedor_cadastro()" value="Cadastrar">
</form>
