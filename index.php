<?php include("includes/conecta_banco.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    if ($email !== '' && $senha !== '') {
        try {
            $stmt = ConectarBanco()->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch();

            if ($usuario) {
                $stored = isset($usuario['senha']) ? $usuario['senha'] : '';

                $authenticated = false;

                if ($stored !== '' && password_verify($senha, $stored)) {
                    $authenticated = true;
                } elseif ($stored === $senha) {
                    $newHash = password_hash($senha, PASSWORD_DEFAULT);
                    ExecutaSQL('UPDATE usuarios SET senha = :senha WHERE id = :id', [':senha' => $newHash, ':id' => $usuario['id']]);
                    $authenticated = true;
                }

                if ($authenticated) {
                    session_start();
                    $_SESSION['id'] = $usuario['id'];
                    $_SESSION['nome'] = $usuario['nome'];
                    $_SESSION['email'] = $usuario['email'];
                    echo "<script>window.location = 'home.php';</script>";
                    exit;
                }
            }
            echo "<script>alert('Email ou Senha incorreta!');</script>";
        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            echo "<script>alert('Erro no servidor. Tente novamente mais tarde.');</script>";
        }
    }
}
?>
<!doctype html>
<html>
  <head>
    <title>Login |</title>
    <?php include("includes/link_login.php"); ?>
    <?php include("includes/scripts_login.php"); ?>
    <?php include("includes/meta_tags.php"); ?>
  </head>
  <body>
    <?php include("includes/menu_nao_logado.php"); ?>
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
        <?php include("includes/form_login.php"); ?>
      </div>
    </div>
  </div>
      <?php include("includes/footer.php"); ?>
  </body>
  <?php include("includes/scripts.php"); ?>
</html>
