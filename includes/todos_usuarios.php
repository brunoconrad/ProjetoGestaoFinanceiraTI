<?php
    if(isset($_GET["exibir_usuarios"]))
    {
      $usuarios = selecionadiversosdados("SELECT * FROM usuarios");
    }
 ?>

<div class="table-responsive-sm">
<table class="table">
  <thead class="thead-dark">
  <tr>
    <th scope="col">Usuário</th>
    <th scope="col">CPF</th>
    <th scope="col">E-mail</th>
    <th scope="col">Endereço</th>
    <th scope="col">Telefone</th>
  </tr>
  </thead>
  <tbody>
<?php
foreach($usuarios as $usu){
  ?>
    <tr>
      <th scope="row"><?php print($usu["nome"]);?></th>
      <td> <?php print($usu["cpf"]); ?>     </td>
      <td> <?php print($usu["email"]); ?>    </td>
      <td style= "white-space: nowrap;"><input readonly="true" type="text" style="border:none; outline:none;" value="<?php print($usu["endereco"]); ?>"</td>
      <td> <?php print($usu["telefone"]); ?> </td>
    </tr>
  <?php } ?>
</tbody>
</table>
</div>
