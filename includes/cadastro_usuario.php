<?php

if (isset($_POST["cadastro_usuario"])) {
  if (!empty($_POST["inputNome"]) && !empty($_POST["inputCpf"]) && !empty($_POST["inputEmail"]) 
    && !empty($_POST["inputEndereco"]) && !empty($_POST["inputSenha"]) && !empty($_POST["inputTelefone"])) {

    $nome = $_POST["inputNome"];
    $cpf = $_POST["inputCpf"];
    $email = $_POST["inputEmail"];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      ?>
      <script>
        alert("E-mail inválido. Verifique o formato antes de enviar.");
      </script>
      <?php
      return;
    }
    $endereco = $_POST["inputEndereco"];
    $telefone = $_POST["inputTelefone"];

    $senhaHash = password_hash($_POST["inputSenha"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, cpf, email, endereco, senha, telefone)
        VALUES (:nome, :cpf, :email, :endereco, :senha, :telefone)";
    $params = [
      ':nome' => $nome,
      ':cpf' => $cpf,
      ':email' => $email,
      ':endereco' => $endereco,
      ':senha' => $senhaHash,
      ':telefone' => $telefone,
    ];

    ExecutaSQL($sql, $params);
    gravalog("cadastro de usuario " . $nome);
    ?>
    <script>
      alert("Cadastro efetuado com sucesso");
    </script>
    <?php
  }
}
?>
<form method="post">
  <div class="form-row">
    <div class="form-group col-md-8">
      <label><strong>Nome</strong></label>
      <input maxlength="200" type="text" name="inputNome" class="form-control" id="inputNome" placeholder="Nome">
    </div>
    <div class="form-group col-md-4">
      <label><strong>CPF</strong></label>
      <input maxlength="14" type="text" name="inputCpf" onkeydown="javascript: fMasc( this, mCPF );" class="form-control" id="inputCpf" placeholder="CPF">
    </div>
  </div>
  <div class="form-group">
    <label><strong>Endereço</strong></label>
    <input type="text" class="form-control" maxlength="400" name="inputEndereco" id="inputEndereco" placeholder="Endereço"/>
  </div>
    <div class="form-row">
  <div class="form-group col-md-8">
    <label><strong>E-mail</strong></label>
    <input maxlength="60" type="email" class="form-control" name="inputEmail" id="inputEmail" placeholder="E-mail">
  </div>
  <div class="form-group col-md-4">
    <label><strong>Telefone</strong></label>
    <input maxlength="14" type="text" class="form-control" name="inputTelefone" onkeydown="javascript: fMasc( this, mTel );" id="inputTelefone" placeholder="Telefone">
  </div>
  </div>
    <div class="form-group">
      <label><strong>Senha</strong></label>
      <input maxlength="200" type="password" class="form-control" name="inputSenha" id="inputSenha" placeholder="Senha">
    </div>
  <input type="submit" name="cadastro_usuario" class="btn btn-primary" value="Cadastrar" onclick="return usuario_cadastro()">
</form>
