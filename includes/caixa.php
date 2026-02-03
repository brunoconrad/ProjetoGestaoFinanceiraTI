<?php

   if(isset($_POST["cadastro_caixa"])){
     if($_POST["inputCaixa"] != ""){

       $caixa = selecionaumdado("SELECT * FROM caixa");
       $novoCaixa = $caixa["dinheiro"] + $_POST["inputCaixa"];
       executasql("update caixa SET dinheiro =" .$novoCaixa);
       gravalog("ajuste de caixa adicionou ".$_POST["inputCaixa"]);
       ?>
        <script>
          alert("Foi depositado R$ <?php print($_POST["inputCaixa"]); ?> no caixa");
          window.location = 'home.php?caixa';
        </script>
       <?php
    }
   }
   if(isset($_POST["cadastro_caixa_baixa"])){
     $caixa = selecionaumdado("SELECT * FROM caixa");
     if(($_POST["inputCaixa"] != "") AND ($_POST["inputCaixa"] <= $caixa["dinheiro"])) {
     $novoCaixa = $caixa["dinheiro"] - $_POST["inputCaixa"];
     executasql("update caixa SET dinheiro =" .$novoCaixa);
     gravalog("ajuste de caixa removeu ".$_POST["inputCaixa"]);
     ?>
      <script>
        alert("Foi retirado R$ <?php print($_POST["inputCaixa"]); ?> do caixa");
        window.location = 'home.php?caixa';
      </script>
     <?php
   }
   else if($_POST["inputCaixa"] > $caixa["dinheiro"]){
     ?>
      <script>
        alert("Saldo Insuficiente! Saldo atual é: <?php print($caixa["dinheiro"]); ?>");
        window.location = 'home.php?caixa';
      </script>
     <?php
   }
 }
?>
 <form method="post">
   <div class="form-group">
     <label><strong>Aumentar Saldo do Caixa</strong></label>
     <input maxlength="14" type="number" id="inputValor" name="inputCaixa" class="form-control" placeholder="Valor">
   </div>
   <input type="submit" name="cadastro_caixa" class="btn btn-danger" onclick="caixa_cadastro()" value="Aumentar">
 </form>
 <hr>
 <form method="post">
   <div class="form-group">
     <label><strong>Diminuir Saldo do Caixa</strong></label>
     <input maxlength="14" type="number" id="inputValor_baixa" name="inputCaixa" class="form-control" placeholder="Valor">
   </div>
   <input type="submit" name="cadastro_caixa_baixa" class="btn btn-danger" onclick="caixa_cadastro_baixa()" value="Diminuir">
 </form>
