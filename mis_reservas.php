<?php
// mis_reservas.php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "dbproyecto");
$conexion->set_charset("utf8");

// Si es admin, mostrar todas las reservas
if ($_SESSION['usuario'] === 'YANDEL FLO') {
    header("Location: admin_reservas.php");
    exit();
}

// Obtener email del usuario (en un sistema real, tendrías esto en la sesión)
// Por ahora usaremos el nombre de usuario como filtro
$usuario = $_SESSION['usuario'];

// Obtener reservas del usuario
$sql = "SELECT * FROM reservas ORDER BY fecha DESC, hora DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mis Reservas - AutoLavado YAN</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  padding: 20px;
  position: relative;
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

.container-custom {
  position: relative;
  z-index: 1;
  max-width: 1400px;
  margin: 0 auto;
}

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
  background: linear-gradient(135deg, #6366f1, #ec4899);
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
  background: linear-gradient(135deg, #6366f1, #ec4899);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-weight: 800;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 12px;
  background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
  padding: 12px 24px;
  border-radius: 50px;
  font-weight: 600;
}

.user-info i {
  color: #6366f1;
  font-size: 1.3rem;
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
  background: linear-gradient(135deg, #6366f1, #4f46e5);
  box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
}

.btn-success {
  background: linear-gradient(135deg, #10b981, #059669);
  box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
}

.btn:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
}

.reservas-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
  gap: 25px;
  margin-top: 30px;
}

.reserva-card {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 30px;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
  animation: fadeIn 0.6s ease forwards;
  opacity: 0;
  border: 2px solid transparent;
}

.reserva-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 5px;
}

.reserva-card.pendiente::before { background: linear-gradient(90deg, #fbbf24, #f59e0b); }
.reserva-card.confirmada::before { background: linear-gradient(90deg, #3b82f6, #2563eb); }
.reserva-card.completada::before { background: linear-gradient(90deg, #10b981, #059669); }
.reserva-card.cancelada::before { background: linear-gradient(90deg, #ef4444, #dc2626); }

@keyframes fadeIn {
  to { opacity: 1; transform: translateY(0); }
}

.reserva-card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
}

.reserva-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
}

.reserva-id {
  font-size: 0.9rem;
  color: #64748b;
  font-weight: 600;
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

.servicio-title {
  font-size: 1.5rem;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.servicio-title i {
  color: #6366f1;
  font-size: 1.8rem;
}

.reserva-info {
  display: flex;
  flex-direction: column;
  gap: 15px;
  margin-bottom: 25px;
}

.info-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  background: #f8fafc;
  border-radius: 12px;
  transition: all 0.3s ease;
}

.info-item:hover {
  background: #f1f5f9;
  transform: translateX(5px);
}

.info-item i {
  font-size: 1.2rem;
  color: #6366f1;
  width: 24px;
  text-align: center;
}

.info-label {
  font-weight: 600;
  color: #64748b;
  font-size: 0.85rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  min-width: 80px;
}

.info-value {
  font-weight: 600;
  color: #1e293b;
  font-size: 1rem;
}

.comentarios {
  background: #f8fafc;
  padding: 15px;
  border-radius: 12px;
  margin-top: 15px;
  border-left: 4px solid #6366f1;
}

.comentarios-label {
  font-weight: 700;
  color: #64748b;
  font-size: 0.85rem;
  margin-bottom: 8px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.comentarios-text {
  color: #1e293b;
  line-height: 1.6;
  font-size: 0.95rem;
}

.reserva-actions {
  display: flex;
  gap: 10px;
  margin-top: 20px;
  padding-top: 20px;
  border-top: 2px solid #f1f5f9;
}

.btn-small {
  flex: 1;
  padding: 12px 20px;
  border: none;
  border-radius: 12px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 0.9rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  text-decoration: none;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.btn-whatsapp {
  background: linear-gradient(135deg, #25D366, #128C7E);
  color: white;
  box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
}

.btn-whatsapp:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(37, 211, 102, 0.5);
  color: white;
}

.empty-state {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(15px);
  border-radius: 25px;
  padding: 80px 40px;
  text-align: center;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
  animation: fadeIn 0.6s ease;
}

.empty-icon {
  font-size: 5rem;
  color: #cbd5e1;
  margin-bottom: 25px;
}

.empty-title {
  font-size: 2rem;
  font-weight: 800;
  color: #1e293b;
  margin-bottom: 15px;
}

.empty-text {
  font-size: 1.1rem;
  color: #64748b;
  margin-bottom: 35px;
}

@media (max-width: 768px) {
  body {
    padding: 15px;
  }

  .header {
    padding: 25px 20px;
  }

  .header-content {
    flex-direction: column;
    align-items: stretch;
  }

  .header h1 {
    font-size: 1.6rem;
  }

  .reservas-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }

  .reserva-card {
    padding: 25px 20px;
  }

  .servicio-title {
    font-size: 1.3rem;
  }

  .reserva-actions {
    flex-direction: column;
  }

  .btn-small {
    width: 100%;
  }
}

::-webkit-scrollbar {
  width: 12px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, #6366f1, #ec4899);
  border-radius: 10px;
}
</style>
</head>
<body>
<div class="container-custom">
  <div class="header">
    <div class="header-content">
      <div class="header-title">
        <i class="fas fa-calendar-check"></i>
        <h1>Mis Reservas</h1>
      </div>
      <div class="d-flex gap-3 flex-wrap align-items-center">
        <div class="user-info">
          <i class="fas fa-user-circle"></i>
          <span><?= htmlspecialchars($usuario) ?></span>
        </div>
        <a href="index.php#reservas" class="btn btn-success">
          <i class="fas fa-plus-circle"></i>
          Nueva Reserva
        </a>
        <a href="index.php" class="btn btn-primary">
          <i class="fas fa-home"></i>
          Inicio
        </a>
      </div>
    </div>
  </div>

  <?php if ($resultado->num_rows > 0): ?>
    <div class="reservas-grid">
      <?php 
      $delay = 0;
      while ($reserva = $resultado->fetch_assoc()): 
        $delay += 0.1;
      ?>
        <div class="reserva-card <?= $reserva['estado'] ?>" style="animation-delay: <?= $delay ?>s;">
          <div class="reserva-header">
            <span class="reserva-id">
              <i class="fas fa-hashtag"></i> Reserva #<?= $reserva['id'] ?>
            </span>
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
          </div>

          <div class="servicio-title">
            <?php
            $iconos_servicio = [
              'Lavado Básico' => 'droplet',
              'Lavado Premium' => 'gem',
              'Detailing' => 'award'
            ];
            $icono = $iconos_servicio[$reserva['servicio']] ?? 'car';
            ?>
            <i class="fas fa-<?= $icono ?>"></i>
            <?= htmlspecialchars($reserva['servicio']) ?>
          </div>

          <div class="reserva-info">
            <div class="info-item">
              <i class="fas fa-user"></i>
              <span class="info-label">Cliente:</span>
              <span class="info-value"><?= htmlspecialchars($reserva['nombre']) ?></span>
            </div>

            <div class="info-item">
              <i class="fas fa-calendar"></i>
              <span class="info-label">Fecha:</span>
              <span class="info-value">
                <?php
                $fecha = new DateTime($reserva['fecha']);
                echo $fecha->format('d/m/Y');
                ?>
              </span>
            </div>

            <div class="info-item">
              <i class="fas fa-clock"></i>
              <span class="info-label">Hora:</span>
              <span class="info-value">
                <?php
                $hora = new DateTime($reserva['hora']);
                echo $hora->format('h:i A');
                ?>
              </span>
            </div>

            <div class="info-item">
              <i class="fas fa-phone"></i>
              <span class="info-label">Teléfono:</span>
              <span class="info-value"><?= htmlspecialchars($reserva['telefono']) ?></span>
            </div>

            <div class="info-item">
              <i class="fas fa-envelope"></i>
              <span class="info-label">Email:</span>
              <span class="info-value"><?= htmlspecialchars($reserva['email']) ?></span>
            </div>
          </div>

          <?php if (!empty($reserva['comentarios'])): ?>
            <div class="comentarios">
              <div class="comentarios-label">
                <i class="fas fa-comment-dots"></i>
                Comentarios
              </div>
              <div class="comentarios-text">
                <?= nl2br(htmlspecialchars($reserva['comentarios'])) ?>
              </div>
            </div>
          <?php endif; ?>

          <div class="reserva-actions">
            <a href="https://wa.me/5215630984593?text=Hola,%20tengo%20una%20consulta%20sobre%20mi%20reserva%20%23<?= $reserva['id'] ?>%20del%20<?= $reserva['fecha'] ?>" 
               target="_blank" class="btn-small btn-whatsapp">
              <i class="fab fa-whatsapp"></i>
              Contactar
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">
        <i class="fas fa-calendar-times"></i>
      </div>
      <h2 class="empty-title">No tienes reservas aún</h2>
      <p class="empty-text">
        ¡Haz tu primera reserva y dale a tu auto el cuidado que merece!
      </p>
      <a href="index.php#reservas" class="btn btn-success">
        <i class="fas fa-plus-circle"></i>
        Hacer mi primera reserva
      </a>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conexion->close(); ?>