<?php
if (isset($_POST["Selecionar_Data"])) {
    if (isset($_GET["contas_pagar"])) {
        if ($_POST["inputDataInicial"] AND $_POST["inputDataFinal"] != "") {
            $Calc_Contas = selecionadiversosdados("SELECT * from despesas where
                        data_vencimento>='" . $_POST["inputDataInicial"] . "' AND
                        data_vencimento<='" . $_POST["inputDataFinal"] . "' AND tipo_conta = 1");
            ?>
            <h5>Contas a Pagar de <span style="color:#00CED1">
                <?php print($_POST["inputDataInicial"]); ?></span> até
                <span style="color:#00CED1"><?php print($_POST["inputDataFinal"]); ?></span></h5>
            <?php
        } else { ?>
            <script>
                alert('Selecione a Data Inicial e a Data Final!');
                window.location = 'home.php?contas_pagar';
            </script>
        <?php }
    } else if (isset($_GET["contas_receber"])) {
        if ($_POST["inputDataInicial"] AND $_POST["inputDataFinal"] != "") {
            $Calc_Contas = selecionadiversosdados("SELECT * from despesas where
                      data_vencimento>='" . $_POST["inputDataInicial"] . "' AND
                      data_vencimento<='" . $_POST["inputDataFinal"] . "' AND tipo_conta = 2");
            ?>
            <h5>Contas a Receber de <span style="color:#00CED1">
                <?php print($_POST["inputDataInicial"]); ?></span> até
                <span style="color:#00CED1"><?php print($_POST["inputDataFinal"]); ?></span></h5>
            <?php
        } else { ?>
            <script>
                alert('Selecione a Data Inicial e a Data Final!');
                window.location = 'home.php?contas_receber';
            </script>
        <?php }
    }
} else {
    if (isset($_GET["contas_pagar"])) {
        $Calc_Contas = selecionadiversosdados("SELECT * FROM despesas WHERE tipo_conta = 1");
    } else if (isset($_GET["contas_receber"])) {
        $Calc_Contas = selecionadiversosdados("SELECT * FROM despesas WHERE tipo_conta = 2");
    }
}
?>
<br>
<?php if (isset($_GET["contas_pagar"])) {
    ?> <div class="row" style="margin-bottom:15px;"> <?php
    include("includes/filtro_data.php");
    include("includes/filtro_mes.php"); ?>
    </div> <?php
    include("includes/filtro_mes_pagar.php");
    include("includes/table_contas_pagar.php");
} ?>
<?php if (isset($_GET["contas_receber"])) { ?>
    <div class="row" style="margin-bottom:15px;"> <?php
    include("includes/filtro_data.php");
    include("includes/filtro_mes.php");
    ?>  </div> <?php
    include("includes/filtro_mes_receber.php");
    include("includes/table_contas_receber.php");
} ?>
<?php if (isset($_GET["contas_pagar"]) || (isset($_GET["contas_receber"]))) { ?>
    <?php
    foreach ($Calc_Contas as $despesa) {
        ?>
        <tr style="background-color:#FFFAFA; white-space: nowrap;">
            <?php if ($despesa["tipo_conta"] == 1) { ?>
                <td><img class="mr-3" src="img/pagar.png" alt="" width="25" height="25"></td>
            <?php } else { ?>
                <td><img class="mr-3" src="img/receber.png" alt="" width="25" height="25"></td>
            <?php } ?>
            <th scope="row"><?php print($despesa["nome"]); ?></th>
            <td style= "white-space: nowrap;"><input readonly="true" type="text" style="border:none; background-color:#FFFAFA; outline:none;" value="<?php print($despesa["cliente"]); ?>"/></td>
            <td>R$ <?php print($despesa["valor"]); ?></td>
            <td>
                <?php
                if ($despesa["pagar"] != 1) {
                    ?>
                    <center><div style="background-color:red; width:20px; height: 20px; border-radius:100%;"></div></center>
                <?php } else { ?>
                    <center><div style="background-color:green; width:20px; height: 20px; border-radius:100%;"></div></center>
                <?php } ?>
            </td>
            <td>
                <center>
                    <?php
                    if ($despesa["tipo_conta"] == 1 AND $despesa["pagar"] == 0) {
                        print($despesa["data_vencimento"]);
                    } else if ($despesa["tipo_conta"] == 1 AND $despesa["pagar"] == 1) {
                        print("Pago");
                    } else if ($despesa["tipo_conta"] == 2 AND $despesa["pagar"] == 0) {
                        print($despesa["data_vencimento"]);
                    } else if ($despesa["tipo_conta"] == 2 AND $despesa["pagar"] == 1) {
                        print("Pago");
                    }
                    ?>
                </center>
            </td>
            <td>
                <?php
                if ($despesa["tipo_conta"] == 1 AND $despesa["pagar"] == 1) {
                    print($despesa["data_pagamento"]);
                } else if ($despesa["tipo_conta"] == 2 AND $despesa["pagar"] == 1) {
                    print($despesa["data_pagamento"]);
                }
                ?>
            </td>
            <td>
                <?php
                if ($despesa["tipo_conta"] == 1) { ?>
                    <a href="?cont_pagar=<?php print($despesa["id"]); ?>">Exibir</a></td>
                <?php }
                else if ($despesa["tipo_conta"] == 2) { ?>
                    <a href="?cont_receber=<?php print($despesa["id"]); ?>">Exibir</a></td>
                <?php } ?>
        </tr>
    <?php }
} ?>
    </tbody>
    </table>
    </div>
