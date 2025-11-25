<?php
// admin_reservas.php - VERSIÓN SIN RESTRICCIÓN (para probar)
session_start();

// ⚠️ COMENTAMOS LA VERIFICACIÓN TEMPORALMENTE PARA PROBAR
/*
if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'YANDEL FLO') {
    header("Location: login.php");
    exit();
}
*/

// ✅ VERIFICACIÓN SIMPLE: Solo que esté logueado
if (!isset($_SESSION['usuario'])) {
    echo "<h1 style='color:red;'>❌ ERROR: No has iniciado sesión</h1>";
    echo "<p>Por favor ve a <a href='login.php'>login.php</a> e inicia sesión primero</p>";
    exit();
}

// MOSTRAR INFO DE DEBUG
echo "<!-- DEBUG: Usuario en sesión: " . $_SESSION['usuario'] . " -->";

$conexion = new mysqli("localhost", "root", "", "dbproyecto");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";

// ELIMINAR RESERVA
if (isset($_GET["eliminar"])) {
    $id = intval($_GET["eliminar"]);
    if ($conexion->query("DELETE FROM reservas WHERE id = $id")) {
        $mensaje = "Reserva eliminada correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al eliminar reserva";
        $tipo_mensaje = "error";
    }
    header("Location: admin_reservas.php");
    exit();
}

// ACTUALIZAR RESERVA
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["actualizar"])) {
    $id = intval($_POST["id"]);
    $nombre = $conexion->real_escape_string($_POST["nombre"]);
    $telefono = $conexion->real_escape_string($_POST["telefono"]);
    $email = $conexion->real_escape_string($_POST["email"]);
    $servicio = $conexion->real_escape_string($_POST["servicio"]);
    $fecha = $conexion->real_escape_string($_POST["fecha"]);
    $hora = $conexion->real_escape_string($_POST["hora"]);
    $estado = $conexion->real_escape_string($_POST["estado"]);
    $comentarios = $conexion->real_escape_string($_POST["comentarios"]);
    
    $sql = "UPDATE reservas SET nombre='$nombre', telefono='$telefono', email='$email', 
            servicio='$servicio', fecha='$fecha', hora='$hora', estado='$estado', 
            comentarios='$comentarios' WHERE id=$id";
    
    if ($conexion->query($sql)) {
        $mensaje = "Reserva actualizada correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al actualizar: " . $conexion->error;
        $tipo_mensaje = "error";
    }
}

// OBTENER TODAS LAS RESERVAS
$resultado = $conexion->query("SELECT * FROM reservas ORDER BY fecha DESC, hora DESC");

if (!$resultado) {
    die("❌ Error en la consulta: " . $conexion->error);
}

$total_reservas = $resultado->num_rows;

// Contar por estado
$pendientes = $conexion->query("SELECT COUNT(*) as total FROM reservas WHERE estado='pendiente'")->fetch_assoc()['total'];
$confirmadas = $conexion->query("SELECT COUNT(*) as total FROM reservas WHERE estado='confirmada'")->fetch_assoc()['total'];
$completadas = $conexion->query("SELECT COUNT(*) as total FROM reservas WHERE estado='completada'")->fetch_assoc()['total'];
$canceladas = $conexion->query("SELECT COUNT(*) as total FROM reservas WHERE estado='cancelada'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestión de Reservas - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

/* ALERTA DE DEBUG */
.debug-alert {
  position: fixed;
  top: 20px;
  right: 20px;
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
  padding: 20px 30px;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(16, 185, 129, 0.4);
  z-index: 9999;
  font-weight: 700;
  font-size: 1.1rem;
  animation: slideInRight 0.5s ease;
}

@keyframes slideInRight {
  from { transform: translateX(400px); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --primary: #6366f1;
  --secondary: #ec4899;
  --success: #10b981;
  --warning: #f59e0b;
  --danger: #ef4444;
  --info: #3b82f6;
  --dark: #1e293b;
  --light: #f8fafc;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  padding: 20px;
  position: relative;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: url('IMAGENES/NEW2.jpg') no-repeat center center fixed;
  background-size: cover;
  opacity: 0.08;
  z-index: 0;
}

.container {
  position: relative;
  z-index: 1;
  max-width: 1600px;
  margin: 0 auto;
}

/* Header */
.header {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(15px);
  border-radius: 25px;
  padding: 35px;
  margin-bottom: 30px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
  animation: slideDown 0.6s ease;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
}

.header-title {
  display: flex;
  align-items: center;
  gap: 18px;
}

.header-title i {
  font-size: 3rem;
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.08); }
}

.header h1 {
  font-size: 2.2rem;
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-weight: 800;
}

.user-badge {
  background: linear-gradient(135deg, var(--success), #059669);
  color: white;
  padding: 12px 25px;
  border-radius: 50px;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
}

.header-buttons {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
}

.btn {
  padding: 14px 28px;
  border: none;
  border-radius: 15px;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  color: white;
  transition: all 0.4s ease;
  font-size: 1rem;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  position: relative;
  overflow: hidden;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.2);
  transition: left 0.5s ease;
}

.btn:hover::before {
  left: 100%;
}

.btn-primary {
  background: linear-gradient(135deg, var(--primary), #4f46e5);
  box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
}

.btn-danger {
  background: linear-gradient(135deg, var(--danger), #dc2626);
  box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
}

.btn:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
}

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 25px;
  margin-bottom: 35px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 30px;
  text-align: center;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
  animation: fadeIn 0.6s ease forwards;
  opacity: 0;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: linear-gradient(45deg, transparent, rgba(99, 102, 241, 0.08), transparent);
  transform: rotate(45deg);
  transition: all 0.6s ease;
}

.stat-card:hover::before {
  left: 100%;
}

.stat-card:nth-child(1) { animation-delay: 0.1s; }
.stat-card:nth-child(2) { animation-delay: 0.2s; }
.stat-card:nth-child(3) { animation-delay: 0.3s; }
.stat-card:nth-child(4) { animation-delay: 0.4s; }
.stat-card:nth-child(5) { animation-delay: 0.5s; }

@keyframes fadeIn {
  to { opacity: 1; transform: translateY(0); }
}

.stat-card:hover {
  transform: translateY(-12px) scale(1.02);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
}

.stat-icon {
  font-size: 3.5rem;
  margin-bottom: 18px;
}

.stat-card:nth-child(1) .stat-icon { color: var(--info); }
.stat-card:nth-child(2) .stat-icon { color: var(--warning); }
.stat-card:nth-child(3) .stat-icon { color: var(--success); }
.stat-card:nth-child(4) .stat-icon { color: var(--primary); }
.stat-card:nth-child(5) .stat-icon { color: var(--danger); }

.stat-label {
  color: #64748b;
  font-size: 1rem;
  font-weight: 600;
  margin-bottom: 12px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.stat-number {
  font-size: 3rem;
  font-weight: 800;
  color: var(--dark);
}

/* Reservas Container */
.reservas-container {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(15px);
  border-radius: 25px;
  padding: 40px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
  animation: fadeIn 0.6s ease 0.6s forwards;
  opacity: 0;
}

.search-filter {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
  flex-wrap: wrap;
}

.search-box {
  flex: 1;
  min-width: 280px;
  padding: 16px 20px 16px 50px;
  border-radius: 15px;
  border: 2px solid #e2e8f0;
  font-size: 1rem;
  transition: all 0.3s ease;
  font-family: 'Poppins', sans-serif;
  position: relative;
}

.search-container {
  position: relative;
  flex: 1;
  min-width: 280px;
}

.search-container i {
  position: absolute;
  left: 18px;
  top: 50%;
  transform: translateY(-50%);
  color: #64748b;
  font-size: 1.1rem;
}

.search-box:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

.filter-select {
  padding: 16px 20px;
  border-radius: 15px;
  border: 2px solid #e2e8f0;
  font-size: 1rem;
  font-family: 'Poppins', sans-serif;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  min-width: 180px;
}

.filter-select:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

/* Message */
.message {
  margin-bottom: 25px;
  padding: 20px 28px;
  border-radius: 15px;
  font-weight: 600;
  animation: slideIn 0.4s ease;
  display: flex;
  align-items: center;
  gap: 15px;
  border-left: 5px solid;
  font-size: 1.05rem;
}

@keyframes slideIn {
  from { opacity: 0; transform: translateX(-20px); }
  to { opacity: 1; transform: translateX(0); }
}

.message.success {
  background: #d1fae5;
  color: #065f46;
  border-color: var(--success);
}

.message.error {
  background: #fee2e2;
  color: #991b1b;
  border-color: var(--danger);
}

.message i {
  font-size: 1.5rem;
}

/* Table */
.table-container {
  overflow-x: auto;
  border-radius: 20px;
  margin-top: 25px;
}

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: white;
  border-radius: 20px;
  overflow: hidden;
}

th {
  background: linear-gradient(135deg, var(--primary), #4f46e5);
  color: white;
  padding: 20px 16px;
  text-align: left;
  font-weight: 700;
  font-size: 0.95rem;
  text-transform: uppercase;
  letter-spacing: 1px;
}

td {
  padding: 18px 16px;
  border-bottom: 1px solid #f1f5f9;
  font-size: 0.95rem;
}

tr:last-child td {
  border-bottom: none;
}

tr {
  transition: all 0.3s ease;
}

tr:hover {
  background: #f8fafc;
  transform: scale(1.005);
}

.badge {
  padding: 8px 16px;
  border-radius: 25px;
  font-size: 0.85rem;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.badge-pendiente {
  background: linear-gradient(135deg, #fef3c7, #fde68a);
  color: #92400e;
}

.badge-confirmada {
  background: linear-gradient(135deg, #dbeafe, #bfdbfe);
  color: #1e40af;
}

.badge-completada {
  background: linear-gradient(135deg, #d1fae5, #a7f3d0);
  color: #065f46;
}

.badge-cancelada {
  background: linear-gradient(135deg, #fee2e2, #fecaca);
  color: #991b1b;
}

input[type="text"],
input[type="email"],
input[type="tel"],
input[type="date"],
input[type="time"],
select,
textarea {
  padding: 10px 14px;
  border-radius: 10px;
  border: 2px solid #e2e8f0;
  width: 100%;
  font-family: 'Poppins', sans-serif;
  transition: all 0.3s ease;
  font-size: 0.9rem;
}

input:focus,
select:focus,
textarea:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

textarea {
  resize: vertical;
  min-height: 60px;
}

.action-buttons {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.btn-small {
  padding: 10px 18px;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 700;
  color: white;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-transform: uppercase;
}

.btn-edit {
  background: linear-gradient(135deg, var(--success), #059669);
  box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.btn-delete {
  background: linear-gradient(135deg, var(--danger), #dc2626);
  box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.btn-whatsapp {
  background: linear-gradient(135deg, #25D366, #128C7E);
  box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
}

.btn-small:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
  body {
    padding: 15px;
  }

  .header,
  .reservas-container {
    padding: 25px 20px;
  }

  .header-content {
    flex-direction: column;
    align-items: stretch;
  }

  .header h1 {
    font-size: 1.6rem;
  }

  .stats-grid {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
  }

  .stat-icon {
    font-size: 2.5rem;
  }

  .stat-number {
    font-size: 2rem;
  }

  table {
    display: block;
  }

  thead {
    display: none;
  }

  tr {
    display: block;
    margin-bottom: 20px;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    padding: 15px;
    background: white;
  }

  td {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border: none;
  }

  td::before {
    content: attr(data-label);
    font-weight: 700;
    color: var(--primary);
    margin-right: 10px;
    text-transform: uppercase;
    font-size: 0.85rem;
  }

  .action-buttons {
    flex-direction: column;
    width: 100%;
  }

  .btn-small {
    width: 100%;
    justify-content: center;
  }
}

::-webkit-scrollbar {
  width: 12px;
  height: 12px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, #4f46e5, var(--secondary));
}
</style>
</head>
<body>

<!-- ALERTA DE DEBUG -->
<div class="debug-alert">
  ✅ ¡Acceso concedido! Usuario: <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong>
</div>

<div class="container">
  <div class="header">
    <div class="header-content">
      <div class="header-title">
        <i class="fas fa-calendar-check"></i>
        <h1>Gestión de Reservas</h1>
      </div>
      <div class="header-buttons">
        <div class="user-badge">
          <i class="fas fa-user-shield"></i>
          <?= htmlspecialchars($_SESSION['usuario']) ?>
        </div>
        <a href="admin.php" class="btn btn-primary">
          <i class="fas fa-users-cog"></i>
          Usuarios
        </a>
        <a href="index.php" class="btn btn-danger">
          <i class="fas fa-home"></i>
          Inicio
        </a>
      </div>
    </div>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-calendar-alt"></i>
      </div>
      <div class="stat-label">Total Reservas</div>
      <div class="stat-number"><?= $total_reservas ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-clock"></i>
      </div>
      <div class="stat-label">Pendientes</div>
      <div class="stat-number"><?= $pendientes ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <div class="stat-label">Confirmadas</div>
      <div class="stat-number"><?= $confirmadas ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-star"></i>
      </div>
      <div class="stat-label">Completadas</div>
      <div class="stat-number"><?= $completadas ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-times-circle"></i>
      </div>
      <div class="stat-label">Canceladas</div>
      <div class="stat-number"><?= $canceladas ?></div>
    </div>
  </div>

  <div class="reservas-container">
    <?php if (!empty($mensaje)): ?>
      <div class="message <?= $tipo_mensaje ?>">
        <i class="fas fa-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
        <?= $mensaje ?>
      </div>
    <?php endif; ?>

    <div class="search-filter">
      <div class="search-container">
        <i class="fas fa-search"></i>
        <input type="text" id="searchBox" class="search-box" placeholder="Buscar por nombre, email o teléfono..." onkeyup="filterReservas()">
      </div>
      <select class="filter-select" id="estadoFilter" onchange="filterReservas()">
        <option value="">Todos los estados</option>
        <option value="pendiente">Pendientes</option>
        <option value="confirmada">Confirmadas</option>
        <option value="completada">Completadas</option>
        <option value="cancelada">Canceladas</option>
      </select>
    </div>

    <div class="table-container">
      <table id="reservasTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Contacto</th>
            <th>Servicio</th>
            <th>Fecha/Hora</th>
            <th>Estado</th>
            <th>Comentarios</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($total_reservas === 0): ?>
            <tr>
              <td colspan="8" style="text-align: center; padding: 40px;">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 15px;"></i>
                <p style="color: #64748b; font-size: 1.2rem; font-weight: 600;">No hay reservas todavía</p>
                <p style="color: #94a3b8; margin-top: 10px;">Las reservas aparecerán aquí cuando los clientes las hagan</p>
              </td>
            </tr>
          <?php else: ?>
            <?php while ($reserva = $resultado->fetch_assoc()): ?>
              <tr>
                <form method="post" action="">
                  <td data-label="ID"><?= $reserva['id'] ?></td>
                  <td data-label="Cliente">
                    <input type="text" name="nombre" value="<?= htmlspecialchars($reserva['nombre']) ?>" required>
                  </td>
                  <td data-label="Contacto">
                    <input type="tel" name="telefono" value="<?= htmlspecialchars($reserva['telefono']) ?>" required style="margin-bottom: 5px;">
                    <input type="email" name="email" value="<?= htmlspecialchars($reserva['email']) ?>" required>
                  </td>
                  <td data-label="Servicio">
                    <select name="servicio" required>
                      <option value="Lavado Básico" <?= $reserva['servicio'] === 'Lavado Básico' ? 'selected' : '' ?>>Lavado Básico</option>
                      <option value="Lavado Premium" <?= $reserva['servicio'] === 'Lavado Premium' ? 'selected' : '' ?>>Lavado Premium</option>
                      <option value="Detailing" <?= $reserva['servicio'] === 'Detailing' ? 'selected' : '' ?>>Detailing Pro</option>
                    </select>
                  </td>
                  <td data-label="Fecha/Hora">
                    <input type="date" name="fecha" value="<?= $reserva['fecha'] ?>" required style="margin-bottom: 5px;">
                    <input type="time" name="hora" value="<?= $reserva['hora'] ?>" required>
                  </td>
                  <td data-label="Estado">
                    <select name="estado" required>
                      <option value="pendiente" <?= $reserva['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                      <option value="confirmada" <?= $reserva['estado'] === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                      <option value="completada" <?= $reserva['estado'] === 'completada' ? 'selected' : '' ?>>Completada</option>
                      <option value="cancelada" <?= $reserva['estado'] === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                    </select>
                    <br><br>
                    <span class="badge badge-<?= $reserva['estado'] ?>">
                      <?php
                      $iconos = [
                        'pendiente' => 'clock',
                        'confirmada' => 'check-circle',
                        'completada' => 'star',
                        'cancelada' => 'times-circle'
                      ];
                      ?>
                      <i class="fas fa-<?= $iconos[$reserva['estado']] ?>"></i>
                      <?= ucfirst($reserva['estado']) ?>
                    </span>
                  </td>
                  <td data-label="Comentarios">
                    <textarea name="comentarios" rows="2"><?= htmlspecialchars($reserva['comentarios']) ?></textarea>
                  </td>
                  <td data-label="Acciones">
                    <div class="action-buttons">
                      <input type="hidden" name="id" value="<?= $reserva['id'] ?>">
                      <button type="submit" name="actualizar" class="btn-small btn-edit">
                        <i class="fas fa-save"></i>
                        Guardar
                      </button>
                      <a href="?eliminar=<?= $reserva['id'] ?>" class="btn-small btn-delete" 
                         onclick="return confirm('¿Eliminar esta reserva?')">
                        <i class="fas fa-trash-alt"></i>
                        Eliminar
                      </a>
                      <a href="https://wa.me/52<?= preg_replace('/[^0-9]/', '', $reserva['telefono']) ?>?text=Hola%20<?= urlencode($reserva['nombre']) ?>,%20tu%20reserva%20del%20<?= $reserva['fecha'] ?>%20está%20<?= $reserva['estado'] ?>" 
                         target="_blank" class="btn-small btn-whatsapp">
                        <i class="fab fa-whatsapp"></i>
                        WhatsApp
                      </a>
                    </div>
                  </td>
                </form>
              </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
// Auto-ocultar alerta de debug
setTimeout(() => {
  const debugAlert = document.querySelector('.debug-alert');
  if (debugAlert) {
    debugAlert.style.opacity = '0';
    debugAlert.style.transform = 'translateX(400px)';
    setTimeout(() => debugAlert.style.display = 'none', 500);
  }
}, 3000);

function filterReservas() {
  const search = document.getElementById("searchBox").value.toLowerCase();
  const estadoFilter = document.getElementById("estadoFilter").value.toLowerCase();
  const rows = document.querySelectorAll("#reservasTable tbody tr");
  
  rows.forEach(row => {
    const nombre = row.querySelector('input[name="nombre"]')?.value.toLowerCase() || '';
    const email = row.querySelector('input[name="email"]')?.value.toLowerCase() || '';
    const telefono = row.querySelector('input[name="telefono"]')?.value.toLowerCase() || '';
    const estado = row.querySelector('select[name="estado"]')?.value.toLowerCase() || '';
    
    const matchSearch = nombre.includes(search) || email.includes(search) || telefono.includes(search);
    const matchEstado = estadoFilter === "" || estado === estadoFilter;
    
    if (matchSearch && matchEstado) {
      row.style.display = "";
      row.style.animation = "fadeIn 0.3s ease";
    } else {
      row.style.display = "none";
    }
  });
}

// Auto-hide messages
setTimeout(() => {
  const msg = document.querySelector('.message');
  if (msg) {
    msg.style.opacity = '0';
    msg.style.transform = 'translateX(-20px)';
    setTimeout(() => msg.style.display = 'none', 300);
  }
}, 5000);

// Loading animation on form submit
document.querySelectorAll('form').forEach(form => {
  form.addEventListener('submit', function(e) {
    const btn = this.querySelector('.btn-edit');
    if (btn) {
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
      btn.disabled = true;
    }
  });
});
</script>
</body>
</html>
<?php $conexion->close(); ?>