<?php
$titles = [
    'cadastro_cliente' => 'Cadastro de Clientes',
    'cadastro_fornecedor' => 'Cadastro de Fornecedores',
    'cadastro_usuario' => 'Cadastro de Usuários',
    'cadastro_contas_pagar' => 'Cadastro de Contas a Pagar',
    'cadastro_contas_receber' => 'Cadastro de Contas a Receber',
    'cont_pagar' => 'Pagar Despesa',
    'contas_receber' => 'Contas a Receber',
    'contas_pagar' => 'Contas a Pagar',
    'exibir_fornecedores' => 'Fornecedores',
    'exibir_usuarios' => 'Usuários',
    'exibir_clientes' => 'Clientes',
    'caixa' => 'Caixa',
];

$despesa = null;
if (isset($_GET['cont_pagar']) || isset($_GET['cont_receber'])) {
    $key = isset($_GET['cont_pagar']) ? 'cont_pagar' : 'cont_receber';
    $id = (int) ($_GET[$key] ?? 0);
    if ($id > 0) {
        $despesa = SelecionaUmDado('SELECT * FROM despesas WHERE id = :id', [':id' => $id]);
    }
}

$printed = false;
foreach ($titles as $key => $label) {
    if (isset($_GET[$key])) {
        if ($key === 'cont_receber' && is_array($despesa) && isset($despesa['nome'])) {
            echo htmlspecialchars($despesa['nome'], ENT_QUOTES, 'UTF-8');
        } else {
            echo $label;
        }
        $printed = true;
        break;
    }
}

if (!$printed) {
    echo 'Resumo Financeiro';
}

?>
