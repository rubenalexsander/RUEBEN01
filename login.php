<?php
session_start();


$PRE_USER = 'Ruben';
$PRE_PASS = '110117';

$mensaje_exito = '';
$mensaje_error = '';

// Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

// Si ya hay sesión iniciada
if (isset($_SESSION['user'])) {
    $usuario = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
} else {
    // Procesamos formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user = trim($_POST['username'] ?? '');
        $pass = trim($_POST['password'] ?? '');

        if ($user === $PRE_USER && $pass === $PRE_PASS) {
            $_SESSION['user'] = $user;
            $mensaje_exito = "¡Bienvenido, " . htmlspecialchars($user, ENT_QUOTES, 'UTF-8') . "! Has ingresado correctamente.";
        } else {
            $usuario_intento = $user !== '' ? htmlspecialchars($user, ENT_QUOTES, 'UTF-8') : 'usuario no correcto';
            $mensaje_error = "Error, eres de Coatzacoalcos '{$usuario_intento}' No perteneces aqui,Retirate por favor.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login en PHP</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
  <main class="card">
    <h1>Login en PHP</h1>

<?php 
if (isset($_SESSION['user'])) { 
    $usuario = htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');
?>
    <div class="success">
      <h2>Bienvenido, Eres de ixhuatlan <?php echo $usuario; ?>:v</h2>
      <p>Iniciaste sesion correctamente.</p>
      <a class="btn" href="login.php?action=logout">Cerrar sesión</a>
    </div>

<?php 
} else { 

    if ($mensaje_exito !== '') {
?>
        <div class="success"><?php echo $mensaje_exito; ?></div>
<?php
    }

    if ($mensaje_error !== '') { 
?>
        <div class="error">
          <p><?php echo $mensaje_error; ?></p>
          <a class="btn" href="login.php">Volver al formulario</a>
        </div>
<?php 
    } 
?>

    <form method="post" action="login.php" class="login-form" novalidate>
      <label for="username">Nombre de usuario</label>
      <input id="username" name="username" type="text" required placeholder="Ingresa tu usuario">

      <label for="password">Contraseña</label>
      <input id="password" name="password" type="password" required placeholder="Ingresa tu contraseña">

      <button type="submit" class="btn">Iniciar sesión</button>
    </form>

<?php 
} 
?>

  </main>
</body>
</html>

