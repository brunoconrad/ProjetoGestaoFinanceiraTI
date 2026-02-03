<?php

if (isset($_GET["cont_pagar"])) {
    $despesa = selecionaumdado("SELECT * FROM despesas WHERE id = '" . $_GET["cont_pagar"] . "'");

    if (isset($_POST["inputPagarConta"])) {
        $caixa = selecionaumdado("SELECT * FROM caixa");
        if (($despesa["valor"]) <= ($caixa["dinheiro"])) {
            executasql("update despesas SET pagar = 1, data_pagamento = now() WHERE id =" . $_GET["cont_pagar"]);
            $caixa = selecionaumdado("SELECT * FROM caixa");
            $novoCaixa = $caixa["dinheiro"] - $despesa["valor"];
            executasql("update caixa SET dinheiro =" . $novoCaixa);
            gravalog("O usuario " . $_SESSION["nome"] . " pagou a conta " . $_GET["cont_pagar"] . " " . $despesa["nome"]);
            ?>
            <script>
                alert("Conta Foi Paga!");
            </script>
            <?php
        } else if ($despesa["valor"] > $caixa["dinheiro"]) {
            ?>
            <script>
                alert("Saldo Insuficiente! Saldo atual é: <?php print($caixa["dinheiro"]); ?>");
                window.location = 'home.php?cont_pagar=<?php print($_GET["cont_pagar"]); ?>';
            </script>
            <?php
        }
    }
    if (isset($_POST["atualizarConta"])) {
        $comprovante = $_FILES["arquivo"];
        $pasta = "comprovante/";
        $nomearquivo = $_GET["cont_pagar"] . $comprovante["name"];

        if (move_uploaded_file($comprovante["tmp_name"], $pasta . $_GET["cont_pagar"] . $comprovante["name"])) {
            executasql("UPDATE despesas SET comprovante ='" . $nomearquivo . "', nome = '" . $_POST["nome"] . "',
           valor = '" . $_POST["valor"] . "' WHERE id = " . $_GET["cont_pagar"]);
            gravalog("editar despesa " . $_GET["cont_pagar"]);
            ?>
            <script>
                alert("Comprovante enviado!");
                window.location = 'home.php?cont_pagar=<?php print($_GET["cont_pagar"]); ?>'
            </script>
            <?php
        } else {
            executasql("UPDATE despesas SET nome = '" . $_POST["nome"] . "',
           valor = '" . $_POST["valor"] . "' WHERE id = " . $_GET["cont_pagar"]);
            gravalog("editar despesa " . $_GET["cont_pagar"]);
            ?>
            <script>
                alert("Despesa foi atualizada!");
                window.location = 'home.php?cont_pagar=<?php print($_GET["cont_pagar"]); ?>'
            </script>
            <?php
        }
    }
} else if (isset($_GET["cont_receber"])) {
    $despesa = selecionaumdado("SELECT * FROM despesas WHERE id = '" . $_GET["cont_receber"] . "'");

    if (isset($_POST["inputReceberConta"])) {
        $caixa = selecionaumdado("SELECT * FROM caixa");

        executasql("update despesas SET pagar = 1, data_pagamento = now() WHERE id =" . $_GET["cont_receber"]);
        $caixa = selecionaumdado("SELECT * FROM caixa");
        $novoCaixa = $caixa["dinheiro"] + $despesa["valor"];
        executasql("update caixa SET dinheiro =" . $novoCaixa);
        gravalog("O usuario " . $_SESSION["nome"] . " recebeu a conta " . $_GET["cont_receber"] . " " . $despesa["nome"]);
        ?>
        <script>
            alert("Conta Foi Recebida!");
        </script>
        <?php
    }
    if (isset($_POST["atualizarConta"])) {
        $comprovante = $_FILES["arquivo"];
        $pasta = "comprovante/";
        $nomearquivo = $_GET["cont_receber"] . $comprovante["name"];

        if (move_uploaded_file($comprovante["tmp_name"], $pasta . $_GET["cont_receber"] . $comprovante["name"])) {
            executasql("UPDATE despesas SET comprovante ='" . $nomearquivo . "', nome = '" . $_POST["nome"] . "',
           valor = '" . $_POST["valor"] . "' WHERE id = " . $_GET["cont_receber"]);
            gravalog("editar despesa " . $_GET["cont_receber"]);
            ?>
            <script>
                alert("Comprovante enviado!");
                window.location = 'home.php?cont_receber=<?php print($_GET["cont_receber"]); ?>'
            </script>
            <?php
        } else {
            executasql("UPDATE despesas SET nome = '" . $_POST["nome"] . "',
           valor = '" . $_POST["valor"] . "' WHERE id = " . $_GET["cont_receber"]);
            gravalog("editar despesa " . $_GET["cont_receber"]);
            ?>
            <script>
                alert("Despesa foi atualizada!");
                window.location = 'home.php?cont_receber=<?php print($_GET["cont_receber"]); ?>'
            </script>
            <?php
        }
    }
}
?>
<div class="row">
  <div class="col-md-12">
    <div class="row">
      <div class="col-sm-6">
        <div class="card">
          <div class="card-body">
                <table class="table">
                  <tbody>
                  <tr>
                    <th>Fornecedor</th>
                      <td><?php print($despesa["cliente"])?></td>
                  </tr>
                  <tr>
                    <th>Despesa</th>
                      <td><?php print($despesa["nome"])?></td>
                  </tr>
                  <tr>
                    <th>Valor</th>
                      <td>R$ <?php print($despesa["valor"])?></td>
                  </tr>
                <tr>
                    <th>Data de Vencimento</th>
                      <td><?php print($despesa["data_vencimento"])?></td>
                  </tr>
                  <?php
                  if($despesa["pagar"] == 1 and $despesa["comprovante"] != "") { ?>
                <tr>
                    <th>Comprovante</th>
                      <td><a href="comprovante/<?php print($despesa["comprovante"]); ?>">Exibir</a></td>
                  </tr>
                <?php } ?>
                  </tbody>
                </table>
          <?php if(isset($_GET["cont_pagar"])) {
              if($despesa["pagar"] == 0) { ?>
              <form class="form" method="post">
                <input type="submit" class="btn btn-primary" name="inputPagarConta" value="Pagar"/>
                   </form>
           <?php if(isset($_POST["inputPagarConta"])) { ?>
                   <script>
                     window.location = 'home.php';
                   </script>
          <?php   }
                }
              }
              ?>
            <?php if(isset($_GET["cont_receber"])) {
              if($despesa["pagar"] == 0) {?>
              <form method="post">
                    <input type="submit" class="btn btn-primary" name="inputReceberConta" value="Receber"/>
                  </form>
                <?php  if(isset($_POST["inputReceberConta"])) { ?>
                  <script>
                    window.location = 'home.php';
                  </script>
            <?php  }
                }
              }
               ?>
          </div>
        </div>
      </div>
      <div class="col-sm-6">
        <div class="card">
          <div class="card-body">
            <h3 class="card-title">Editar Conta</h3>
              <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                  <label><strong>Nome</strong></label>
                  <input type="text" name="nome" class="form-control" value="<?php print($despesa["nome"]); ?>"/>
                </div>
                <div class="form-group">
                  <label><strong>Valor</strong></label>
                  <input type="text" name="valor" class="form-control" value="<?php print($despesa["valor"]); ?>"/>
                </div>
              <?php
                  if($despesa["pagar"] == 1){ ?>
                    <input type="file" name="arquivo"/> <br><br>
              <?php } ?>
              <input type="submit" value="Salvar" name="atualizarConta" class="btn btn-primary"/>
            </form>
          </div>
        </div>
      </div>
    </div>
    <br>
  </div>
</div>
