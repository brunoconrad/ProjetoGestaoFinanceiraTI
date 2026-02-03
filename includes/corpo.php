<?php
$routes = [
    'cadastro_cliente' => 'includes/cadastro_cliente.php',
    'cadastro_fornecedor' => 'includes/cadastro_fornecedor.php',
    'cadastro_usuario' => 'includes/cadastro_usuario.php',
    'cadastro_contas_pagar' => 'includes/cadastro_contas_pagar.php',
    'cadastro_contas_receber' => 'includes/cadastro_contas_receber.php',
    'mostrar_despesas' => 'includes/mostrar_despesas.php',
    'cont_pagar' => 'includes/despesa.php',
    'cont_receber' => 'includes/despesa.php',
    'contas_pagar' => 'includes/mostrar_despesas.php',
    'contas_receber' => 'includes/mostrar_despesas.php',
    'exibir_fornecedores' => 'includes/todos_fornecedores.php',
    'exibir_usuarios' => 'includes/todos_usuarios.php',
    'exibir_clientes' => 'includes/todos_clientes.php',
    'caixa' => 'includes/caixa.php',
    'contasPagarRestanes' => 'includes/contasPagarRestanes.php',
    'contasReceberRestanes' => 'includes/contasReceberRestanes.php',
];

if (empty($_GET) && empty($_POST)) {
    include __DIR__ . '/principal.php';
    return;
}

foreach ($routes as $key => $file) {
    if (isset($_GET[$key])) {

        $path = dirname(__DIR__) . '/' . $file;
        if (is_file($path)) {
            include $path;
        }

        return;
    }
}

include __DIR__ . '/principal.php';
