<?php

if(isset($_POST["mes"])){
  if($_POST["mes"] != "Selecione") {
    $Calc_Contas = selecionadiversosdados("SELECT * from despesas where
    month(data_vencimento) = '".$_POST["mes"]."' AND tipo_conta = 2");
}

else{ ?>
  <script>
    alert('Selecione o Mês!');
    window.location = 'home.php?contas_receber';
  </script>
<?php }
}

?>
