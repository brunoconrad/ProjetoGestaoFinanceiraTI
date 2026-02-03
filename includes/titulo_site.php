<?php
$map = [
    'cadastro_cliente' => ['Cadastro de Clientes - Gestor Financeiro', 'img/clientes.png'],
    'cadastro_fornecedor' => ['Cadastro de Fornecedores - Gestor Financeiro', 'img/fornecedor.png'],
    'cadastro_usuario' => ['Cadastro de Usuários - Gestor Financeiro', 'img/usuario.png'],
    'cadastro_contas_pagar' => ['Cadastro de Contas a Pagar - Gestor Financeiro', 'img/pagar.png'],
    'cadastro_contas_receber' => ['Cadastro de Contas a Receber - Gestor Financeiro', 'img/receber.png'],
    'cont_pagar' => ['Pagar Conta - Gestor Financeiro', 'img/pagar.png'],
    'cont_receber' => ['Receber Conta - Gestor Financeiro', 'img/receber.png'],
    'contas_receber' => ['Contas a Receber - Gestor Financeiro', 'img/receber.png'],
    'contas_pagar' => ['Contas a Pagar - Gestor Financeiro', 'img/pagar.png'],
    'exibir_fornecedores' => ['Fornecedores - Gestor Financeiro', 'img/todos_fornecedores.png'],
    'exibir_usuarios' => ['Usuários - Gestor Financeiro', 'img/todos_usuarios.png'],
    'exibir_clientes' => ['Clientes - Gestor Financeiro', 'img/todos_clientes.png'],
    'caixa' => ['Clientes - Gestor Financeiro', 'img/moeda.png'],
];

$title = 'Resumo Financeiro - Gestor Financeiro';
$icon = 'img/resumo.png';

foreach ($map as $key => $val) {
    if (isset($_GET[$key])) {
        $title = $val[0];
        $icon = $val[1];
        break;
    }
}

echo "<title>{$title}</title>\n";
echo "<link rel=\"icon\" href=\"{$icon}\" type=\"image/png\" sizes=\"16x16\">\n";

?>