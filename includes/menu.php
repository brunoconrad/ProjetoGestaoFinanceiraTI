<?php

  if(isset($_GET["deslogar"])){
    session_start();
    session_destroy();
      ?>
      <script>
        window.location = 'index.php';
      </script>
      <?php
    }
 ?>
<style>
  .nav_top{
  border: 1px solid #d4d4d4;
  border-width: 0 0 1px;
  background-image: linear-gradient(to bottom,#fff,#f2f2f2);
  }

.dropdown-menu .sub-menu {
  left: 100%;
  position: absolute;
  top: 0;
  visibility: hidden;
  margin-top: -1px;
}

.dropdown-menu li:hover .sub-menu {
  visibility: visible;
}

.dropdown:hover .dropdown-menu {
  display: block;
}

.nav-tabs .dropdown-menu,
.nav-pills .dropdown-menu,
.navbar .dropdown-menu {
  margin-top: 0;
}
</style>
<nav class="navbar navbar-expand-lg navbar-light bg-light nav_top">
  <a class="navbar-brand" href="home.php">Empresa</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">

      <li class="nav-item dropdown ">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
          Clientes
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="?cadastro_cliente"><img class="mr-3" src="img/clientes.png" alt="" width="20" height="20">Cadastrar Clientes</a>
          <a class="dropdown-item" href="?exibir_clientes"><img class="mr-3" src="img/todos_clientes.png" alt="" width="20" height="20">Exibir Clientes</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
          Contas
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="?cadastro_contas_pagar"><img src="img/pagar1.png" width="20" height="20" style="margin-right: 3px;">Contas a Pagar</a>
          <a class="dropdown-item" href="?cadastro_contas_receber"><img src="img/receber1.png" width="20" height="20" style="margin-right: 3px;">Contas a Receber</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
          Fornecedores
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="?cadastro_fornecedor"><img src="img/fornecedores1.jpg" width="20" height="20" style="margin-right: 3px;">Cadastrar Fornecedores</a>
          <a class="dropdown-item" href="?exibir_fornecedores"><img src="img/todos_fornecedores.png" width="20" height="20" style="margin-right: 3px;">Exibir Fornecedores</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
          Usuários
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="?cadastro_usuario"><img class="mr-3" src="img/usuario.png" alt="" width="20" height="20">Cadastrar Usuários</a>
          <a class="dropdown-item" href="?exibir_usuarios"><img class="mr-3" src="img/todos_usuarios.png" alt="" width="20" height="20">Exibir Usuários</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link" role="button" href="?deslogar">Sair</a>
      </li>
    </ul>
  </div>
</nav>
