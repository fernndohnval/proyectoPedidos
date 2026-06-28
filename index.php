<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <div class="container mt-3">
        <header class="header mb-4">
            <h1 class="title pt-2">Iniciar Sesión</h1>
            <p class="sub-title">Ingrese sus credenciales para acceder a su cuenta</p>
        </header>
        <div class="section-form p-4">
            <div class="section-content">
                <form class="form p-5" action="datos.php" method="POST">
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="usuario" name="usuario" required>
                    </div>
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                    </div>
                    <button type="submit" class="btn btn-outline-success w-100">Iniciar Sesión</button>
                </form>
                <div class="banner-form">
                    <img class="banner" src="img/EVENTO SAN JUAN.jpg" alt="">
                </div>
            </div>
        </div>
    </div>
</body>

</html>