<?php
    if(isset($_GET["exibir_clientes"]))
    {
      $clientes = selecionadiversosdados("SELECT * FROM clientes");
    }
 ?>

<div class="table-responsive-sm">
<table class="table">
  <thead class="thead-dark">
  <tr>
    <th scope="col">Fornecedor</th>
    <th scope="col">CNPJ</th>
    <th scope="col">E-mail</th>
    <th scope="col">Endereço</th>
    <th scope="col">Site</th>
    <th scope="col">Telefone</th>
  </tr>
  </thead>
  <tbody>
<?php
foreach($clientes as $cli){
  ?>
    <tr>
      <th style= "white-space: nowrap;"><input readonly="true" type="text" style="border:none; outline:none;" value="<?php print($cli["nome"]);?>"/></th>
      <td> <?php print($cli["cpf"]); ?> </td>
      <td> <?php print($cli["email"]); ?> </td>
      <td style= "white-space: nowrap;"><input readonly="true" type="text" style="border:none; outline:none;" value="<?php print($cli["endereco"]); ?>"/></td>
      <td> <?php print($cli["site"]); ?> </td>
      <td> <?php print($cli["telefone"]); ?> </td>
    </tr>
  <?php } ?>
</tbody>
</table>
</div>
