<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica PHP - Hola Mundo</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="estilo/estilo.css">
</head>
<body>

    <div class="profile-card">
        <img src="img/foto-perfil.jpg" alt="Mi Foto de Perfil" class="profile-img">

        <h1 class="saludo-principal">
            <?php 
                echo "¡Hola Mundo!"; 
            ?>
        </h1>

        <p class="descripcion">
            <?php 
                echo "Bienvenido a mi primera práctica combinando PHP, HTML y CSS de forma externa."; 
            ?>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>