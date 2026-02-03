<?php

$images = [
    'cadastro_cliente' => 'clientes.png',
    'cadastro_fornecedor' => 'fornecedor.png',
    'cadastro_usuario' => 'usuario.png',
    'cadastro_contas_pagar' => 'pagar.png',
    'cadastro_contas_receber' => 'receber.png',
    'cont_pagar' => 'pagar.png',
    'cont_receber' => 'receber.png',
    'contas_receber' => 'receber.png',
    'contas_pagar' => 'pagar.png',
    'exibir_fornecedores' => 'todos_fornecedores.png',
    'exibir_usuarios' => 'todos_usuarios.png',
    'exibir_clientes' => 'todos_clientes.png',
    'caixa' => 'moeda.png',
];

$src = 'img/resumo.png';
foreach ($images as $key => $file) {
    if (isset($_GET[$key])) {
        $src = 'img/' . $file;
        break;
    }
}
?>
<img class="mr-3" src="<?php echo htmlspecialchars($src, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="48" height="48">

