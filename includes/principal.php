
<?php

 $totalContasPagar = selecionaumdado("SELECT sum(valor) FROM despesas WHERE tipo_conta = 1 and pagar = 0");
 $totalContasReceber = selecionaumdado("SELECT sum(valor) FROM despesas WHERE tipo_conta = 2 and pagar = 0");

$valorPagar = 0;
if (is_array($totalContasPagar) && count($totalContasPagar) > 0) {
  $first = reset($totalContasPagar);
  if ($first !== null) {
    $valorPagar = (float) $first;
  }
}

$valorReceber = 0;
if (is_array($totalContasReceber) && count($totalContasReceber) > 0) {
  $first = reset($totalContasReceber);
  if ($first !== null) {
    $valorReceber = (float) $first;
  }
}

?>
<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title"><strong>Contas a Pagar</strong></h3>
        <h4 class="card-text" style="color:red"><?php
        if($valorPagar != 0){
          print("R$ ".$valorPagar);
        }
        else{
          print("R$ 0");
        }
        ?>
      </h4>
      <?php
      if($valorPagar != 0){ ?>
      <a href="?contasPagarRestanes" class="btn">Exibir Contas</a>
    <?php }
    else{ ?>
        <a href="#" class="btn disabled">Exibir Contas</a>
      <?php
    }
     ?>
      </div>
    </div>
  </div>
  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title"><strong>Contas a Receber</strong></h3>
        <h4 class="card-text" style="color:#32CD32"><?php
        if($valorReceber != 0){
          print("R$ ".$valorReceber);
        }
        else{
          print("R$ 0");
        }
        ?></h4>
        <?php
        if($valorReceber != 0){ ?>
        <a href="?contasReceberRestanes" class="btn">Exibir Contas</a>
      <?php }
      else{ ?>
          <a href="#" class="btn disabled">Exibir Contas</a>
        <?php
      } ?>
      </div>
    </div>
  </div>
</div>
