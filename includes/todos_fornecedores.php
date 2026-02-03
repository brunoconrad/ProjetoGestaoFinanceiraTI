<?php
    if(isset($_GET["exibir_fornecedores"]))
    {
      $fornecedores = selecionadiversosdados("SELECT * FROM fornecedores");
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
foreach($fornecedores as $forn){
  ?>
    <tr>
      <th scope="row" style= "white-space: nowrap;"><input readonly="true" type="text" style="border:none; outline:none;" value="<?php print($forn["nome"]);?>"/></th>
      <td> <?php print($forn["cnpj"]); ?>     </td>
      <td> <?php print($forn["email"]); ?>    </td>
      <td style= "white-space: nowrap;"><input readonly="true" type="text" style="border:none; outline:none;" value="<?php print($forn["endereco"]); ?>"/></td>
      <td> <?php print($forn["site"]); ?>     </td>
      <td> <?php print($forn["telefone"]); ?> </td>
    </tr>
  <?php } ?>
</tbody>
</table>
</div>
