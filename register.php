<?php
$conexion = new mysqli("localhost", "root", "", "dbproyecto");
$conexion->set_charset("utf8");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $password = $_POST['password']; // NO escapar antes de hashear

    $stmtCheck = $conexion->prepare("SELECT id FROM usuarios WHERE nombre = ?");
    $stmtCheck->bind_param("s", $nombre);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows > 0) {
        $mensaje = "❌ El usuario ya existe. Usa otro nombre.";
    } else {
        // ✅ HASHEAR LA CONTRASEÑA CORRECTAMENTE
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmtInsert = $conexion->prepare("INSERT INTO usuarios (nombre, password) VALUES (?, ?)");
        $stmtInsert->bind_param("ss", $nombre, $passwordHash);

        if ($stmtInsert->execute()) {
            $mensaje = "✅ Registro exitoso. <a href='login.php'>Iniciar sesión</a>";
        } else {
            $mensaje = "❌ Error al registrar.";
        }

        $stmtInsert->close();
    }

    $stmtCheck->close();
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Crear Cuenta</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    overflow: hidden;
    position: relative;
  }

  body::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: url('IMAGENES/NEW.jpg') no-repeat center center;
    background-size: cover;
    opacity: 0.15;
    z-index: 0;
  }

  .animated-bg {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
  }

  .circle {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    animation: float 20s infinite;
  }

  .circle:nth-child(1) { width: 80px; height: 80px; top: 10%; left: 20%; animation-delay: 0s; }
  .circle:nth-child(2) { width: 120px; height: 120px; top: 60%; left: 80%; animation-delay: 2s; }
  .circle:nth-child(3) { width: 60px; height: 60px; top: 80%; left: 10%; animation-delay: 4s; }
  .circle:nth-child(4) { width: 100px; height: 100px; top: 30%; left: 70%; animation-delay: 6s; }

  @keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.3; }
    50% { transform: translateY(-50px) rotate(180deg); opacity: 0.6; }
  }

  .container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 40px 35px;
    border-radius: 25px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    text-align: center;
    position: relative;
    z-index: 2;
    animation: slideIn 0.6s ease-out;
  }

  @keyframes slideIn {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .logo {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
  }

  .logo i {
    font-size: 38px;
    color: white;
  }

  h2 {
    color: #333;
    margin-bottom: 8px;
    font-size: 1.8rem;
    font-weight: 700;
  }

  .subtitle {
    color: #666;
    margin-bottom: 25px;
    font-size: 0.95rem;
  }

  .input-group {
    position: relative;
    margin: 22px 0;
  }

  .input-group i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #667eea;
    font-size: 18px;
  }

  input[type="text"], input[type="password"] {
    width: 100%;
    padding: 14px 15px 14px 45px;
    border-radius: 12px;
    border: 2px solid #e0e0e0;
    font-size: 16px;
    transition: all 0.3s ease;
    background: white;
  }

  input[type="text"]:focus, input[type="password"]:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
  }

  button {
    width: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 14px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    margin-top: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    position: relative;
    overflow: hidden;
  }

  button:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
  }

  .mensaje {
    margin-top: 18px;
    padding: 12px;
    border-radius: 10px;
    font-weight: 600;
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    color: #155724;
    box-shadow: 0 5px 15px rgba(132, 250, 176, 0.3);
  }

  .mensaje a {
    color: #0056b3;
    text-decoration: none;
    font-weight: 700;
  }

  .divider {
    display: flex;
    align-items: center;
    margin: 25px 0;
    color: #999;
  }

  .divider::before,
  .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e0e0e0;
  }

  .divider span {
    padding: 0 15px;
    font-size: 14px;
  }

  .login-link {
    margin-top: 20px;
    color: #666;
    font-size: 15px;
  }

  .login-link a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
  }

  @media (max-width: 768px) {
    .container {
      max-width: 380px;
      padding: 35px 25px;
    }

    h2 {
      font-size: 1.6rem;
    }

    .logo {
      width: 70px;
      height: 70px;
    }

    .logo i {
      font-size: 32px;
    }

    input, button {
      font-size: 15px;
    }
  }

  @media (max-width: 480px) {
    body {
      padding: 10px;
    }

    .container {
      width: 100%;
      border-radius: 15px;
      padding: 30px 20px;
    }

    h2 {
      font-size: 1.4rem;
    }

    input, button {
      font-size: 14px;
      padding: 12px 12px 12px 40px;
    }

    .subtitle {
      font-size: 0.9rem;
    }
  }
</style>
</head>
<body>
  <div class="animated-bg">
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
  </div>

  <div class="container">
    <div class="logo">
      <i class="fas fa-user-plus"></i>
    </div>
    
    <h2>Crear Cuenta</h2>
    <p class="subtitle">Únete y comienza tu experiencia</p>
    
    <form method="POST" action="register.php">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="nombre" placeholder="Nombre de usuario" required />
      </div>

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Contraseña" required id="password" />
      </div>

      <button type="submit"><i class="fas fa-rocket"></i> Registrarse</button>
    </form>

    <?php if (!empty($mensaje)): ?>
      <div class="mensaje"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <div class="divider">
      <span>o</span>
    </div>

    <p class="login-link">
      ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
    </p>
  </div>
</body>
</html>