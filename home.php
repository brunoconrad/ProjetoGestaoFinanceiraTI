<?php
  session_start();
  if(isset($_SESSION["id"])) {
    if($_SESSION["id"] != 0){
 include("includes/conecta_banco.php");

?>
<!DOCTYPE html>
<html>
<head>
    <?php include("includes/link_css.php"); ?>
    <?php include("includes/meta_tags.php"); ?>
    <?php include("includes/titulo_site.php"); ?>
</head>
<body class="bg-light">
  <?php include("includes/menu.php"); ?>
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-2"><?php include("includes/menu_lateral.php"); ?></div>
        <div class="col-md-8">
          <main role="main" class="container" style="display:table;">
            <div class="d-flex align-items-center p-3 my-3 text-white-50 bg-dark rounded shadow-sm">
                <?php include("includes/imagens.php"); ?>
              <div class="lh-150">
                <h3 class="mb-0 text-white lh-100">
                  <?php
                  include("includes/titulo.php");
                  ?>
                </h3>
              </div>
            </div>
            <div class="my-3 p-3 bg-white rounded shadow-sm">
               <?php include("includes/corpo.php"); ?>
            </div>
          </main>
        </div>
          <div class="col-md-2"></div>
    </div>
  </div>
  <?php include("includes/footer.php"); ?>
</body>
  <?php include("includes/scripts.php"); ?>
</html>
<?php } }
else{
  $_SESSION["id"] = 0;
?>
<script>
  alert("Você não pode fazer isso!");
  window.location = 'index.php';
</script>
<?php }   ?>
