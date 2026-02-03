<div class="my-3 p-3 bg-dark rounded shadow-sm">
  <?php
    $caixa = selecionaumdado("SELECT * FROM caixa");
      if($caixa["dinheiro"] <= 0){
        ?> <img src="img/saldo.png" width="35" height="22" style="margin-right: 5px;"><a style="color:red; font-size:20px;"><strong><?php print("R$ ".$caixa["dinheiro"]); ?></strong></a><?php
      }
      else{
        ?> <img src="img/saldo.png" width="35" height="22" style="margin-right: 5px;"><a style="color:#32CD32; font-size:20px;"><strong><?php print("R$ ".$caixa["dinheiro"]); ?></strong></a><?php
      }
  ?>
</div>
<div class="my-3 p-3 bg-white rounded shadow-sm">
  <a style="text-decoration:none;" href="home.php"><img src="img/resumo.png" width="20" height="20" style="margin-right: 3px;">Resumo Financeiro</a>
</div>
<div class="my-3 p-3 bg-white rounded shadow-sm">
  <a style="text-decoration:none;" href="?contas_pagar"><img src="img/pagar.png" width="20" height="20" style="margin-right: 3px;">Contas a Pagar</a>
</div>
<div class="my-3 p-3 bg-white rounded shadow-sm">
  <a style="text-decoration:none;" href="?contas_receber"><img src="img/receber.png" width="20" height="20" style="margin-right: 3px;">Contas a Receber</a>
</div>
<div class="my-3 p-3 bg-white rounded shadow-sm">
  <a style="text-decoration:none;" href="?caixa"><img src="img/moeda.png" width="20" height="20" style="margin-right: 3px;">Caixa</a>
</div>
