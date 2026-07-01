<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>RRHH MVC</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <!-- NAVBAR -->
    <div class="topbar">
        <nav>
            <a href="index.php?page=colaboradores">Colaboradores</a>
            <a href="index.php?page=perfiles">Perfiles Laborales</a>
            <a href="index.php?page=reporte">Reporte</a>
        </nav>
    </div>

    <!-- CONTENIDO -->
    <div class="container">
        <?= $content ?? '' ?>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        ©
        <?= date("Y") ?> iTECH Contrataciones
    </div>

</body>

</html>