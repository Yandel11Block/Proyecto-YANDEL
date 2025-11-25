<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'YANDEL FLO') {
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "dbproyecto");
$conexion->set_charset("utf8");

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["editar"])) {
    $id = intval($_POST["id"]);
    $nombre = $conexion->real_escape_string($_POST["nombre"]);
    $password = $conexion->real_escape_string($_POST["password"]);
    
    if ($conexion->query("UPDATE usuarios SET nombre='$nombre', password='$password' WHERE id=$id")) {
        $mensaje = "Usuario actualizado correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al actualizar usuario";
        $tipo_mensaje = "error";
    }
}

if (isset($_GET["eliminar"])) {
    $id = intval($_GET["eliminar"]);
    if ($conexion->query("DELETE FROM usuarios WHERE id = $id")) {
        $mensaje = "Usuario eliminado correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al eliminar usuario";
        $tipo_mensaje = "error";
    }
    header("Location: admin.php");
    exit();
}

$resultado = $conexion->query("SELECT * FROM usuarios");
$total_usuarios = $resultado->num_rows;

$admin_count = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE nombre = 'YANDEL FLO'")->fetch_assoc()['total'];
$regular_count = $total_usuarios - $admin_count;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Administrador</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --primary: #6366f1;
  --primary-dark: #4f46e5;
  --secondary: #ec4899;
  --success: #10b981;
  --danger: #ef4444;
  --warning: #f59e0b;
  --dark: #1e293b;
  --light: #f8fafc;
  --gray: #64748b;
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
  background: url('IMAGENES/NEW.jpg') no-repeat center center fixed;
  background-size: cover;
  opacity: 0.1;
  z-index: 0;
}

.container {
  position: relative;
  z-index: 1;
  width: 100%;
  max-width: 1400px;
  margin: 0 auto;
}

/* Header */
.header {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  padding: 30px;
  margin-bottom: 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.3);
  animation: slideDown 0.5s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.header-title {
  display: flex;
  align-items: center;
  gap: 15px;
}

.header-title i {
  font-size: 2.5rem;
  color: var(--primary);
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}

.header h1 {
  font-size: 2rem;
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-weight: 700;
}

.header-buttons {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.btn {
  padding: 12px 24px;
  border: none;
  border-radius: 12px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  color: white;
  transition: all 0.3s ease;
  font-size: 15px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  position: relative;
  overflow: hidden;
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
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
}

.btn-secondary {
  background: linear-gradient(135deg, var(--secondary), #f43f5e);
  box-shadow: 0 4px 15px rgba(236, 72, 153, 0.4);
}

.btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

/* Stats Cards */
.stats-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
  margin-bottom: 30px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  padding: 30px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
  transition: all 0.3s ease;
  animation: fadeIn 0.6s ease forwards;
  opacity: 0;
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: linear-gradient(45deg, transparent, rgba(99, 102, 241, 0.1), transparent);
  transform: rotate(45deg);
  transition: all 0.5s ease;
}

.stat-card:hover::before {
  left: 100%;
}

.stat-card:nth-child(1) { animation-delay: 0.1s; }
.stat-card:nth-child(2) { animation-delay: 0.2s; }
.stat-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes fadeIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.stat-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

.stat-icon {
  font-size: 3rem;
  margin-bottom: 15px;
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.stat-label {
  color: var(--gray);
  font-size: 0.95rem;
  font-weight: 500;
  margin-bottom: 10px;
}

.stat-number {
  font-size: 2.8rem;
  font-weight: 700;
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Users Container */
.users-container {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  padding: 35px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.3);
  animation: fadeIn 0.6s ease 0.4s forwards;
  opacity: 0;
}

.users-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
  margin-bottom: 30px;
}

.users-header h2 {
  font-size: 1.8rem;
  color: var(--dark);
  display: flex;
  align-items: center;
  gap: 12px;
}

.search-container {
  position: relative;
  width: 100%;
  max-width: 350px;
  display: flex;
  align-items: center;
}

.search-box {
  width: 100%;
  padding: 14px 20px 14px 45px;
  border-radius: 15px;
  border: 2px solid #e2e8f0;
  font-size: 15px;
  transition: all 0.3s ease;
  background: white;
  font-family: 'Poppins', sans-serif;
}

.search-box:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

.search-container i {
  position: absolute;
  left: 16px;
  color: var(--gray);
  font-size: 1rem;
  pointer-events: none;
}

/* Messages */
.message {
  margin-bottom: 25px;
  padding: 18px 24px;
  border-radius: 15px;
  font-weight: 500;
  animation: slideIn 0.4s ease;
  display: flex;
  align-items: center;
  gap: 12px;
  border-left: 4px solid;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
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
  font-size: 1.3rem;
}

/* Table */
.table-container {
  overflow-x: auto;
  margin-top: 25px;
  border-radius: 15px;
}

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: white;
  border-radius: 15px;
  overflow: hidden;
}

th {
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  color: white;
  padding: 18px;
  text-align: left;
  font-weight: 600;
  font-size: 0.95rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

td {
  padding: 18px;
  border-bottom: 1px solid #f1f5f9;
}

tr:last-child td {
  border-bottom: none;
}

tr {
  transition: all 0.3s ease;
}

tr:hover {
  background: #f8fafc;
  transform: scale(1.01);
}

.badge {
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.badge-admin {
  background: linear-gradient(135deg, #fbbf24, #f59e0b);
  color: white;
  box-shadow: 0 2px 10px rgba(251, 191, 36, 0.3);
}

.badge-user {
  background: linear-gradient(135deg, #94a3b8, #64748b);
  color: white;
  box-shadow: 0 2px 10px rgba(148, 163, 184, 0.3);
}

input[type="text"],
input[type="password"] {
  padding: 10px 14px;
  border-radius: 10px;
  border: 2px solid #e2e8f0;
  width: 100%;
  font-family: 'Poppins', sans-serif;
  transition: all 0.3s ease;
}

input[type="text"]:focus,
input[type="password"]:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.action-buttons {
  display: flex;
  gap: 8px;
}

.btn-icon {
  border: none;
  border-radius: 10px;
  padding: 10px 16px;
  color: white;
  cursor: pointer;
  font-size: 0.9rem;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.btn-edit {
  background: linear-gradient(135deg, var(--success), #059669);
  box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
}

.btn-delete {
  background: linear-gradient(135deg, var(--danger), #dc2626);
  box-shadow: 0 2px 10px rgba(239, 68, 68, 0.3);
}

.btn-icon:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
  .header,
  .users-header {
    flex-direction: column;
    text-align: center;
  }

  .header h1 {
    font-size: 1.5rem;
  }

  .search-container {
    max-width: 100%;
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
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    background: white;
    padding: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
    font-weight: 600;
    color: var(--primary);
    margin-right: 10px;
  }

  .action-buttons {
    flex-direction: column;
    width: 100%;
  }

  .btn-icon {
    width: 100%;
    justify-content: center;
  }
}

/* Scrollbar */
::-webkit-scrollbar {
  width: 10px;
  height: 10px;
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
  background: linear-gradient(135deg, var(--primary-dark), var(--secondary));
}
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <div class="header-title">
      <i class="fas fa-shield-alt"></i>
      <h1>Panel de Administrador</h1>
    </div>
    <div class="header-buttons">
      <a href="index.html" class="btn btn-secondary">
        <i class="fas fa-home"></i>
        Inicio
      </a>
      <a href="login.php" class="btn btn-primary">
        <i class="fas fa-sign-out-alt"></i>
        Cerrar Sesión
      </a>
    </div>
  </div>

  <div class="stats-container">
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-users"></i>
      </div>
      <div class="stat-label">Total de Usuarios</div>
      <div class="stat-number"><?= $total_usuarios ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-crown"></i>
      </div>
      <div class="stat-label">Administradores</div>
      <div class="stat-number"><?= $admin_count ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-user"></i>
      </div>
      <div class="stat-label">Usuarios Regulares</div>
      <div class="stat-number"><?= $regular_count ?></div>
    </div>
  </div>

  <div class="users-container">
    <?php if (!empty($mensaje)): ?>
      <div class="message <?= $tipo_mensaje ?>">
        <i class="fas fa-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
        <?= $mensaje ?>
      </div>
    <?php endif; ?>

    <div class="users-header">
      <h2>
        <i class="fas fa-user-cog"></i>
        Gestión de Usuarios
      </h2>
      <div class="search-container">
        <i class="fas fa-search"></i>
        <input type="text" id="searchBox" class="search-box" placeholder="Buscar usuario..." onkeyup="filterUsers()">
      </div>
    </div>

    <div class="table-container">
      <table id="usersTable">
        <thead>
          <tr>
            <th><i class="fas fa-user"></i> Usuario</th>
            <th><i class="fas fa-key"></i> Contraseña</th>
            <th><i class="fas fa-id-badge"></i> Rol</th>
            <th><i class="fas fa-tools"></i> Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
              <form method="post" action="">
                <td data-label="Usuario">
                  <input type="text" name="nombre" value="<?= htmlspecialchars($fila['nombre']) ?>" required>
                </td>
                <td data-label="Contraseña">
                  <input type="text" name="password" value="<?= htmlspecialchars($fila['password']) ?>" required>
                </td>
                <td data-label="Rol">
                  <span class="badge <?= $fila['nombre'] === 'YANDEL FLO' ? 'badge-admin' : 'badge-user' ?>">
                    <i class="fas fa-<?= $fila['nombre'] === 'YANDEL FLO' ? 'crown' : 'user' ?>"></i>
                    <?= $fila['nombre'] === 'YANDEL FLO' ? 'Administrador' : 'Usuario' ?>
                  </span>
                </td>
                <td data-label="Acciones">
                  <div class="action-buttons">
                    <input type="hidden" name="id" value="<?= $fila['id'] ?>">
                    <button type="submit" name="editar" class="btn-icon btn-edit">
                      <i class="fas fa-edit"></i>
                      Editar
                    </button>
                    <a href="?eliminar=<?= $fila['id'] ?>" class="btn-icon btn-delete" 
                       onclick="return confirm('¿Estás seguro de eliminar al usuario <?= htmlspecialchars($fila['nombre']) ?>?')">
                      <i class="fas fa-trash-alt"></i>
                      Eliminar
                    </a>
                  </div>
                </td>
              </form>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function filterUsers() {
  const search = document.getElementById("searchBox").value.toLowerCase();
  const rows = document.querySelectorAll("#usersTable tbody tr");
  
  rows.forEach(row => {
    const name = row.querySelector('input[name="nombre"]').value.toLowerCase();
    if (name.includes(search)) {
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

// Add loading animation on form submit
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