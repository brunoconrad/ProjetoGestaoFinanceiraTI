
<div class="table-responsive-sm">
<table class="table">
  <thead class="thead-dark">
  <tr>
    <th></th>
    <th scope="col">Conta</th>
    <th scope="col">Cliente</th>
    <th scope="col">Valor</th>
    <th scope="col"><center>Vencimento</center></th>
    <th scope="col">Despesa</th>
  </tr>
  </thead>
  <tbody>

<?php
    if(isset($_GET["contasReceberRestanes"]))
    {
      $conta_receber = selecionadiversosdados("SELECT * FROM despesas WHERE tipo_conta = 2 and pagar = 0");
    }
foreach($conta_receber as $despesa){
 ?>
  <tr style="background-color:#FFFAFA; white-space: nowrap;">
    <td><img class="mr-3" src="img/receber.png" alt="" width="25" height="25"></td>
    <th scope="row"><?php print($despesa["nome"]);?></th>
    <td style= "white-space: nowrap;"><input readonly="true" type="text" style="border:none; outline:none;" value="<?php print($despesa["cliente"]); ?>"/></td>
    <td>R$ <?php print($despesa["valor"]); ?></td>
    <td><center> <?php print($despesa["data_vencimento"]); ?> </center></td>
    <td><a href="?cont_receber=<?php print($despesa["id"]);?>">Exibir</a></td>
  </tr>
<?php }   ?>
</tbody>
</table>
</div>
