<?php 
$faculdade = "Fatec Jahu";
?>

<!-- JAMAIS REALIZE ECHO ANTES DO <!DOCTYPE html> -->

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página HTML</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1> PHP + HTML</h1>

    <a href="https://fatecjahu.edu.br/" target="_blank" class="btn btn-danger" ><?php echo $faculdade;?></a> <!-- target ="_blank" abre uma nova guia -->

    <?php
    $local = "Rua Frei Galvão, s/n - Jahu-SP";
    $foto = "https://lh4.googleusercontent.com/proxy/LX0vC_km0MOQHqhbNk5eN7FiyGGwLR1c8il04Ddvwkzf4kTM5fh_xK_CpZ6bR0v0sBnRfIXyRDdl1g798d4FdRu6y-KRNw";
    $telefone = "(14) 3624-8000";
    $email = "contato@fatecjahu.edu.br";
    $html = "<div class='alert alert-warning mx-5' role='alert'>$faculdade </div>"; // quando tem aspas no seu código da váriavel, é bom trocar por apostrofo, pois o php interpretaria as aspas como fim de código
    echo $html;
    ?>

<div class="card" style="width: 18rem;">
  <img src="<?= $foto ?>" class="card-img-top" alt="<?php echo $faculdade;?>"
  <div class="card-body">
    <h5 class="card-title"><?= $faculdade?></h5>
    <p class="card-text"><?= $local?></p>
    <p class="card-text">
        <a href="tel:<?= $telefone ?>"><?= 'Ligar para a Fatec' ?></a>
    </p>
    <p class="card-text">
        <a href="mailto:<?= $email ?>"><?= $email ?></a>
    </p>
    <a href="https://fatecjahu.edu.br/" target="_blank" class="btn btn-danger"><?= 'Ir ao Site' ?></a>
  </div>
</div>



    <script src="js/script.js"></script> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>   
</body>

</html>