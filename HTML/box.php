<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cobra Kai - Sistema de Miembros</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #000;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
            background: linear-gradient(125deg, #000000 0%, #0a0a0a 100%);
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(255, 0, 0, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(255, 255, 0, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 40% 80%, rgba(255, 0, 0, 0.1) 0%, transparent 50%);
            z-index: -1;
        }

        header {
            background: 
                linear-gradient(135deg, #1a1a1a 25%, transparent 25%) -10px 0,
                linear-gradient(225deg, #1a1a1a 25%, transparent 25%) -10px 0,
                linear-gradient(315deg, #1a1a1a 25%, transparent 25%),
                linear-gradient(45deg, #1a1a1a 25%, transparent 25%);
            background-size: 20px 20px;
            background-color: #000;
            padding: 20px 0;
            border-bottom: 2px solid #333;
            position: relative;
            overflow: hidden;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
        }

        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-grow: 1;
        }

        .logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffcc00;
            box-shadow: 0 0 15px rgba(255, 204, 0, 0.7);
            margin-bottom: 10px;
        }

        .logo-name {
            width: 200px;
            height: auto;
            filter: drop-shadow(0 0 8px rgba(255, 204, 0, 0.7));
        }

        .main-container {
            display: flex;
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
            gap: 40px;
        }

        .form-section {
            flex: 1;
            min-width: 320px;
            max-width: 400px;
        }

        .table-section {
            flex: 2;
            min-width: 700px;
            overflow: hidden;
        }

        .content-box {
            background: linear-gradient(135deg, #111 0%, #222 100%);
            border: 2px solid #ffcc00;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(255, 204, 0, 0.5);
            transition: all 0.3s ease;
        }

        .content-box:hover {
            box-shadow: 0 0 30px rgba(255, 204, 0, 0.8);
            transform: translateY(-3px);
        }

        .box-header {
            background: linear-gradient(90deg, #ff3333 0%, #ffcc00 50%, #ff3333 100%);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .box-title {
            color: white;
            font-size: 1.3rem;
            font-weight: bold;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.7);
        }

        .box-content {
            padding: 25px;
            background-color: rgba(0, 0, 0, 0.7);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #ffcc00;
            font-weight: bold;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid #ffcc00;
            border-radius: 5px;
            color: white;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #ff3333;
            box-shadow: 0 0 15px rgba(255, 51, 51, 0.7);
            background-color: rgba(255, 255, 255, 0.15);
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 13px 22px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
            flex: 1;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #ff3333 0%, #cc0000 100%);
            color: white;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #cc0000 0%, #990000 100%);
            box-shadow: 0 0 20px rgba(255, 51, 51, 0.9);
            transform: scale(1.05);
        }

        .btn-update {
            background: linear-gradient(135deg, #ffcc00 0%, #ff9900 100%);
            color: #000;
        }

        .btn-update:hover {
            background: linear-gradient(135deg, #ff9900 0%, #cc6600 100%);
            box-shadow: 0 0 20px rgba(255, 204, 0, 0.9);
            transform: scale(1.05);
        }

        .btn-cancel {
            background: linear-gradient(135deg, #666 0%, #333 100%);
            color: white;
        }

        .btn-cancel:hover {
            background: linear-gradient(135deg, #333 0%, #000 100%);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
        }

        /* ESTILOS PARA LA TABLA DESLIZABLE */
        .table-container {
            width: 100%;
            overflow-x: auto;
            position: relative;
            border: 2px solid #ff3333;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.8);
            padding: 5px;
            margin-top: 15px;
        }

        .table-container::-webkit-scrollbar {
            height: 10px;
            background-color: #222;
            border-radius: 5px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #ff3333 0%, #ffcc00 100%);
            border-radius: 5px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(90deg, #ffcc00 0%, #ff3333 100%);
        }

        .scroll-controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }

        .scroll-btn {
            background: linear-gradient(135deg, #ff3333 0%, #cc0000 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .scroll-btn:hover {
            background: linear-gradient(135deg, #cc0000 0%, #990000 100%);
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(255, 51, 51, 0.7);
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        th {
            background: linear-gradient(90deg, #ff3333 0%, #ffcc00 100%);
            color: white;
            padding: 16px 12px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ffcc00;
            position: sticky;
            top: 0;
            z-index: 10;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border: 1px solid #333;
            color: #ddd;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }

        tr:hover {
            background-color: rgba(255, 204, 0, 0.15);
        }

        tr:hover td {
            color: white;
            border-color: #ffcc00;
        }

        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-edit {
            background: linear-gradient(135deg, #ffcc00 0%, #ff9900 100%);
            color: #000;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s ease;
            min-width: 70px;
            text-align: center;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #ff9900 0%, #cc6600 100%);
            box-shadow: 0 0 12px rgba(255, 204, 0, 0.9);
            transform: translateY(-2px);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff3333 0%, #cc0000 100%);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s ease;
            min-width: 80px;
            text-align: center;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #cc0000 0%, #990000 100%);
            box-shadow: 0 0 12px rgba(255, 51, 51, 0.9);
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            border: 2px solid;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success {
            background-color: rgba(0, 100, 0, 0.2);
            color: #4CAF50;
            border-color: #4CAF50;
        }

        .error {
            background-color: rgba(100, 0, 0, 0.2);
            color: #ff3333;
            border-color: #ff3333;
        }

        .info {
            background-color: rgba(0, 100, 100, 0.2);
            color: #00ccff;
            border-color: #00ccff;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #ffcc00;
            font-size: 1.3rem;
            font-weight: bold;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            margin: 20px 0;
        }

        .member-count {
            text-align: center;
            margin-top: 20px;
            padding: 12px;
            background: linear-gradient(90deg, #ff3333 0%, #ffcc00 100%);
            border-radius: 5px;
            font-weight: bold;
            color: black;
            font-size: 1.1rem;
        }

        footer {
            background-color: #000;
            border-top: 3px solid #ff3333;
            border-bottom: 3px solid #ffcc00;
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-top: 50px;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 51, 51, 0.1) 50%, transparent 100%);
            z-index: 0;
        }

        footer p {
            color: #fff;
            font-size: 1.2rem;
            position: relative;
            z-index: 1;
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
            font-weight: bold;
        }

        @media (max-width: 1100px) {
            .main-container {
                flex-direction: column;
                max-width: 95%;
            }
            
            .form-section {
                max-width: 100%;
            }
            
            .table-section {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo-container">
                <img src="cobra.jpg" alt="Logo Cobra Kai" class="logo" onerror="this.style.display='none'">
                 <li><a href="menu.html" target="_blank">Cobra</a></li>
                <img src="kai.png" alt="Cobra Kai" class="logo-name" onerror="this.innerHTML='<h1>Cobra Kai</h1>'">
            </div>
        </div>
    </header>

    <?php
    // CONEXIÓN A LA BASE DE DATOS
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "cobra_kai_miembros";

    // Crear conexión
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Verificar conexión
    if (!$conn) {
        // Si no puede conectar a la base de datos, intentar crear la base de datos
        $conn = mysqli_connect($servername, $username, $password);
        
        if (!$conn) {
            die("<div class='message error'>Error de conexión: " . mysqli_connect_error() . "</div>");
        }
        
        // Crear base de datos
        $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
        if (mysqli_query($conn, $sql)) {
            mysqli_select_db($conn, $dbname);
            
            // Crear tabla
            $sql = "CREATE TABLE IF NOT EXISTS miembros (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nombre_completo VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                telefono VARCHAR(15),
                fecha_nacimiento DATE,
                rango_karate ENUM('Blanco', 'Amarillo', 'Naranja', 'Verde', 'Azul', 'Marrón', 'Negro') DEFAULT 'Blanco',
                fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            if (!mysqli_query($conn, $sql)) {
                die("<div class='message error'>Error creando tabla: " . mysqli_error($conn) . "</div>");
            }
            
            // Verificar si hay datos
            $check_sql = "SELECT COUNT(*) as count FROM miembros";
            $check_result = mysqli_query($conn, $check_sql);
            $row = mysqli_fetch_assoc($check_result);
            
            // Insertar datos de ejemplo si está vacía
            if ($row['count'] == 0) {
                $sql = "INSERT INTO miembros (nombre_completo, email, telefono, fecha_nacimiento, rango_karate) VALUES
                        ('Miguel Diaz', 'miguel@cobrakai.com', '555-0101', '2005-03-15', 'Negro'),
                        ('Samantha LaRusso', 'sam@cobrakai.com', '555-0102', '2005-07-22', 'Marrón'),
                        ('Robby Keene', 'robby@cobrakai.com', '555-0103', '2004-11-10', 'Negro'),
                        ('Tory Nichols', 'tory@cobrakai.com', '555-0104', '2004-09-05', 'Azul')";
                
                mysqli_query($conn, $sql);
            }
        } else {
            die("<div class='message error'>Error creando base de datos: " . mysqli_error($conn) . "</div>");
        }
    }

    // Inicializar variables
    $message = "";
    $message_type = "";
    $id = "";
    $nombre_completo = "";
    $email = "";
    $telefono = "";
    $fecha_nacimiento = "";
    $rango_karate = "Blanco";
    $is_editing = false;

    // Procesar formulario para crear o actualizar miembro
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Sanitizar entradas
        $nombre_completo = mysqli_real_escape_string($conn, $_POST['nombre_completo']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $telefono = mysqli_real_escape_string($conn, $_POST['telefono']);
        $fecha_nacimiento = mysqli_real_escape_string($conn, $_POST['fecha_nacimiento']);
        $rango_karate = mysqli_real_escape_string($conn, $_POST['rango_karate']);
        
        if (isset($_POST['submit'])) {
            // Crear nuevo miembro
            $sql = "INSERT INTO miembros (nombre_completo, email, telefono, fecha_nacimiento, rango_karate) 
                    VALUES ('$nombre_completo', '$email', '$telefono', '$fecha_nacimiento', '$rango_karate')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "¡Miembro inscrito exitosamente! ¡STRIKE FIRST!";
                $message_type = "success";
                
                // Limpiar formulario
                $nombre_completo = $email = $telefono = $fecha_nacimiento = "";
                $rango_karate = "Blanco";
            } else {
                $message = "Error: " . mysqli_error($conn);
                $message_type = "error";
            }
        }
        
        // Actualizar miembro
        if (isset($_POST['update'])) {
            $id = mysqli_real_escape_string($conn, $_POST['id']);
            
            $sql = "UPDATE miembros SET 
                    nombre_completo='$nombre_completo', 
                    email='$email', 
                    telefono='$telefono', 
                    fecha_nacimiento='$fecha_nacimiento', 
                    rango_karate='$rango_karate' 
                    WHERE id=$id";
            
            if (mysqli_query($conn, $sql)) {
                $message = "¡Miembro actualizado! ¡NO MERCY!";
                $message_type = "success";
                
                // Limpiar formulario
                $id = $nombre_completo = $email = $telefono = $fecha_nacimiento = "";
                $rango_karate = "Blanco";
                $is_editing = false;
            } else {
                $message = "Error actualizando miembro: " . mysqli_error($conn);
                $message_type = "error";
            }
        }
        
        // Cancelar edición
        if (isset($_POST['cancel'])) {
            $id = $nombre_completo = $email = $telefono = $fecha_nacimiento = "";
            $rango_karate = "Blanco";
            $is_editing = false;
            $message = "Edición cancelada";
            $message_type = "info";
        }
    }

    // Procesar solicitud para editar miembro
    if (isset($_GET['edit'])) {
        $id = mysqli_real_escape_string($conn, $_GET['edit']);
        $sql = "SELECT * FROM miembros WHERE id=$id";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $nombre_completo = $row['nombre_completo'];
            $email = $row['email'];
            $telefono = $row['telefono'];
            $fecha_nacimiento = $row['fecha_nacimiento'];
            $rango_karate = $row['rango_karate'];
            $is_editing = true;
            $message = "Editando miembro: " . $row['nombre_completo'];
            $message_type = "info";
        }
    }

    // Procesar solicitud para eliminar miembro
    if (isset($_GET['delete'])) {
        $id = mysqli_real_escape_string($conn, $_GET['delete']);
        $sql = "DELETE FROM miembros WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            $message = "¡Miembro eliminado! ¡COBRA KAI NO MUERE!";
            $message_type = "success";
        } else {
            $message = "Error eliminando miembro: " . mysqli_error($conn);
            $message_type = "error";
        }
    }

    // Obtener todos los miembros para la tabla
    $sql = "SELECT * FROM miembros ORDER BY fecha_inscripcion DESC";
    $result = mysqli_query($conn, $sql);
    $total_miembros = mysqli_num_rows($result);
    ?>

    <div class="main-container">
        <div class="form-section">
            <?php if ($message): ?>
            <div class="content-box">
                <div class="box-content">
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="content-box">
                <div class="box-header">
                    <h2 class="box-title"><?php echo $is_editing ? '✏️ EDITAR MIEMBRO' : '🥋 NUEVO MIEMBRO'; ?></h2>
                </div>
                <div class="box-content">
                    <form method="post" action="">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        
                        <div class="form-group">
                            <label for="nombre_completo">NOMBRE COMPLETO *</label>
                            <input type="text" id="nombre_completo" name="nombre_completo" 
                                   value="<?php echo htmlspecialchars($nombre_completo); ?>" required 
                                   placeholder="Ej: Miguel Diaz">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">CORREO ELECTRÓNICO *</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($email); ?>" required
                                   placeholder="Ej: miguel@cobrakai.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="telefono">TELÉFONO</label>
                            <input type="tel" id="telefono" name="telefono" 
                                   value="<?php echo htmlspecialchars($telefono); ?>"
                                   placeholder="Ej: 555-0101">
                        </div>
                        
                        <div class="form-group">
                            <label for="fecha_nacimiento">FECHA DE NACIMIENTO</label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" 
                                   value="<?php echo $fecha_nacimiento; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="rango_karate">RANGO DE KARATE</label>
                            <select id="rango_karate" name="rango_karate">
                                <option value="Blanco" <?php echo $rango_karate == 'Blanco' ? 'selected' : ''; ?>>⚪ Blanco</option>
                                <option value="Amarillo" <?php echo $rango_karate == 'Amarillo' ? 'selected' : ''; ?>>🟡 Amarillo</option>
                                <option value="Naranja" <?php echo $rango_karate == 'Naranja' ? 'selected' : ''; ?>>🟠 Naranja</option>
                                <option value="Verde" <?php echo $rango_karate == 'Verde' ? 'selected' : ''; ?>>🟢 Verde</option>
                                <option value="Azul" <?php echo $rango_karate == 'Azul' ? 'selected' : ''; ?>>🔵 Azul</option>
                                <option value="Marrón" <?php echo $rango_karate == 'Marrón' ? 'selected' : ''; ?>>🟤 Marrón</option>
                                <option value="Negro" <?php echo $rango_karate == 'Negro' ? 'selected' : ''; ?>>⚫ Negro</option>
                            </select>
                        </div>
                        
                        <div class="buttons">
                            <?php if ($is_editing): ?>
                                <button type="submit" name="update" class="btn btn-update">🔥 ACTUALIZAR</button>
                                <button type="submit" name="cancel" class="btn btn-cancel">✖ CANCELAR</button>
                            <?php else: ?>
                                <button type="submit" name="submit" class="btn btn-submit">🥋 INSCRIBIR MIEMBRO</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="table-section">
            <div class="content-box">
                <div class="box-header">
                    <h2 class="box-title">🥋 MIEMBROS DE COBRA KAI</h2>
                </div>
                <div class="box-content">
                    <?php if ($total_miembros > 0): ?>
                    <div class="table-container" id="tableContainer">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>NOMBRE</th>
                                    <th>EMAIL</th>
                                    <th>TELÉFONO</th>
                                    <th>FECHA NAC.</th>
                                    <th>RANGO</th>
                                    <th>ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['nombre_completo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['fecha_nacimiento'])); ?></td>
                                    <td>
                                        <?php 
                                        $rango_icon = '';
                                        $rango_color = '';
                                        switch($row['rango_karate']) {
                                            case 'Blanco': $rango_icon = '⚪'; $rango_color = '#ffffff'; break;
                                            case 'Amarillo': $rango_icon = '🟡'; $rango_color = '#ffff00'; break;
                                            case 'Naranja': $rango_icon = '🟠'; $rango_color = '#ff9900'; break;
                                            case 'Verde': $rango_icon = '🟢'; $rango_color = '#00ff00'; break;
                                            case 'Azul': $rango_icon = '🔵'; $rango_color = '#0066ff'; break;
                                            case 'Marrón': $rango_icon = '🟤'; $rango_color = '#996633'; break;
                                            case 'Negro': $rango_icon = '⚫'; $rango_color = '#000000'; break;
                                            default: $rango_icon = '⚪'; $rango_color = '#ffffff';
                                        }
                                        ?>
                                        <span style="color: <?php echo $rango_color; ?>; font-weight: bold;">
                                            <?php echo $rango_icon . ' ' . $row['rango_karate']; ?>
                                        </span>
                                    </td>
                                    <td class="actions">
                                        <a href="?edit=<?php echo $row['id']; ?>" class="btn-edit">✏ EDITAR</a>
                                        <a href="?delete=<?php echo $row['id']; ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('¿STRIKE LAST? ¿Eliminar a <?php echo htmlspecialchars(addslashes($row['nombre_completo'])); ?>?')">🗑 ELIMINAR</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Controles de desplazamiento -->
                    <div class="scroll-controls">
                        <button class="scroll-btn" onclick="scrollTable(-200)">
                            ← IZQUIERDA
                        </button>
                        <button class="scroll-btn" onclick="scrollTable(200)">
                            DERECHA →
                        </button>
                    </div>
                    
                    <div class="member-count">
                        🐍 Total de miembros: <strong><?php echo $total_miembros; ?></strong>
                    </div>
                    <?php else: ?>
                    <div class="empty-message">
                        <p>¡NO HAY MIEMBROS INSCRITOS!</p>
                        <p style="font-size: 1rem; margin-top: 10px; color: #ff3333;">
                            ¡STRIKE FIRST! - Inscribe al primer miembro del dojo.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 ™ Cobra Kai Dojo 🐍🥋🔥 | Sistema de Gestión de Miembros</p>
    </footer>

    <script>
        // Función para desplazar la tabla
        function scrollTable(amount) {
            const tableContainer = document.getElementById('tableContainer');
            tableContainer.scrollLeft += amount;
        }

        // También se puede desplazar con las flechas del teclado
        document.addEventListener('keydown', function(event) {
            const tableContainer = document.getElementById('tableContainer');
            if (event.key === 'ArrowLeft') {
                tableContainer.scrollLeft -= 100;
            } else if (event.key === 'ArrowRight') {
                tableContainer.scrollLeft += 100;
            }
        });

        // Animación al cargar
        document.addEventListener('DOMContentLoaded', function() {
            const tableContainer = document.getElementById('tableContainer');
            if (tableContainer) {
                tableContainer.scrollLeft = 0;
            }
        });
    </script>

    <?php
    // Cerrar conexión
    mysqli_close($conn);
    ?>
</body>
</html>