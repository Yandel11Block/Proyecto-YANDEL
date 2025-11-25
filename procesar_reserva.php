<?php
// procesar_reserva.php
session_start();

$conexion = new mysqli("localhost", "root", "", "dbproyecto");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recibir datos del formulario
    $nombre = $conexion->real_escape_string(trim($_POST["nombre"]));
    $telefono = $conexion->real_escape_string(trim($_POST["telefono"]));
    $email = $conexion->real_escape_string(trim($_POST["email"]));
    $servicio = $conexion->real_escape_string(trim($_POST["servicio"]));
    $fecha = $conexion->real_escape_string(trim($_POST["fecha"]));
    $hora = $conexion->real_escape_string(trim($_POST["hora"]));
    $comentarios = $conexion->real_escape_string(trim($_POST["comentarios"]));
    
    // Validaciones básicas
    if (empty($nombre) || empty($telefono) || empty($email) || empty($servicio) || empty($fecha) || empty($hora)) {
        $mensaje = "Por favor completa todos los campos obligatorios";
        $tipo = "error";
    } else {
        // Preparar consulta SQL
        $sql = "INSERT INTO reservas (nombre, telefono, email, servicio, fecha, hora, comentarios, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendiente')";
        
        $stmt = $conexion->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("sssssss", $nombre, $telefono, $email, $servicio, $fecha, $hora, $comentarios);
            
            if ($stmt->execute()) {
                $mensaje = "¡Reserva creada exitosamente! ID: " . $stmt->insert_id;
                $tipo = "success";
                
                // Opcional: Enviar a WhatsApp
                $whatsapp_msg = urlencode("Nueva reserva:\n👤 $nombre\n📅 $fecha $hora\n🚗 $servicio");
                header("Location: index.php?reserva=success#reservas");
                exit();
            } else {
                $mensaje = "Error al guardar la reserva: " . $stmt->error;
                $tipo = "error";
            }
            
            $stmt->close();
        } else {
            $mensaje = "Error en la preparación: " . $conexion->error;
            $tipo = "error";
        }
    }
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva Procesada</title>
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .message-container {
            background: white;
            border-radius: 25px;
            padding: 50px 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon {
            font-size: 5rem;
            margin-bottom: 25px;
        }

        .success .icon {
            color: #10b981;
        }

        .error .icon {
            color: #ef4444;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #333;
        }

        .success h2 {
            color: #10b981;
        }

        .error h2 {
            color: #ef4444;
        }

        p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 10px;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }

        @media (max-width: 768px) {
            .message-container {
                padding: 40px 25px;
            }

            h2 {
                font-size: 1.6rem;
            }

            .icon {
                font-size: 4rem;
            }
        }
    </style>
</head>
<body>
    <div class="message-container <?= $tipo ?>">
        <div class="icon">
            <?php if ($tipo === "success"): ?>
                <i class="fas fa-check-circle"></i>
            <?php else: ?>
                <i class="fas fa-exclamation-circle"></i>
            <?php endif; ?>
        </div>
        
        <h2><?= $tipo === "success" ? "¡Reserva Exitosa!" : "Error en la Reserva" ?></h2>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
        
        <div>
            <a href="index.php" class="btn">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
            <?php if ($tipo === "success"): ?>
                <a href="https://wa.me/5215630984593?text=Hola,%20acabo%20de%20hacer%20una%20reserva" target="_blank" class="btn btn-secondary">
                    <i class="fab fa-whatsapp"></i> Contactar WhatsApp
                </a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>