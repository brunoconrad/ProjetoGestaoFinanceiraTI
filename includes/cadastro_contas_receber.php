<?php

   if(isset($_POST["cadastro_despesas"])){
     if($_POST["inputCliente"] AND $_POST["inputValor"] AND
        $_POST["inputData"] AND $_POST["inputDespesa"]  != ""){

      $sql = "INSERT INTO despesas (cliente, valor, data_vencimento, nome, tipo_conta, data_pagamento, pagar)
        VALUES (:cliente, :valor, :data_vencimento, :nome, :tipo_conta, :data_pagamento, :pagar)";
      $params = [
          ':cliente' => $_POST['inputCliente'],
          ':valor' => $_POST['inputValor'],
          ':data_vencimento' => $_POST['inputData'],
          ':nome' => $_POST['inputDespesa'],
          ':tipo_conta' => 2,
          ':data_pagamento' => null,
          ':pagar' => 0,
      ];
        $cadastro = ExecutaSQL($sql, $params);
        gravalog("cadastro de contas a receber " . $_POST['inputDespesa']);
        ?>
        <script>
          alert("Cadastro efetuado com sucesso");
          window.location = 'home.php?contas_receber';
        </script>
        <?php
    }
   }
?>
 <form method="post">
   <div class="form-group">
     <label><strong>Cliente</strong></label>
     <select class="form-control" name="inputCliente" id="inputCliente">
        <option></option>
     <?php
        $clientes = selecionadiversosdados("SELECT * FROM clientes");
        foreach($clientes as $cli)
        {
          ?>
          <option name="<?php print($cli["nome"]); ?>"><?php print($cli["nome"]); print(" - "); print($cli["cpf"]); ?></option>
          <?php
        }
      ?>
    </select>
   </div>
   <div class="form-group">
     <label><strong>Nome da Despesa</strong></label>
     <input maxlength="200" type="text" id="inputDespesa" name="inputDespesa" class="form-control" placeholder="Nome da Despesa">
   </div>
   <div class="row">
   <div class="form-group col-md-4">
     <label><strong>Valor</strong></label>
     <input maxlength="14" type="number" id="inputValor" name="inputValor" class="form-control" placeholder="Valor">
   </div>
   <div class="form-group col-md-4">
     <label><strong>Data de Pagamento</strong></label>
     <input type="date" class="form-control" id="inputData" maxlength="400" name="inputData" placeholder="Data"/>
   </div>
 </div>
  <input type="submit" name="cadastro_despesas" class="btn btn-primary" onclick="return cadastro_contas_receber()" value="Cadastrar">
 </form>
