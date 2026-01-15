<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cobra Kai Dojo - Sistema de Miembros</title>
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

        /* Header con efecto Cobra Kai */
        .hero {
            background: 
                linear-gradient(135deg, #1a1a1a 25%, transparent 25%) -10px 0,
                linear-gradient(225deg, #1a1a1a 25%, transparent 25%) -10px 0,
                linear-gradient(315deg, #1a1a1a 25%, transparent 25%),
                linear-gradient(45deg, #1a1a1a 25%, transparent 25%);
            background-size: 20px 20px;
            background-color: #000;
            padding: 80px 20px;
            text-align: center;
            border-bottom: 3px solid #ff3333;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 51, 51, 0.1) 50%, transparent 70%);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            color: #ffcc00;
            text-shadow: 0 0 20px rgba(255, 204, 0, 0.7);
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .hero p {
            font-size: 1.5rem;
            color: #fff;
            max-width: 800px;
            margin: 0 auto;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        /* Contenedor principal */
        .main-container {
            display: flex;
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
            gap: 40px;
        }

        /* Sección 1: Eventos y Torneos */
        .seccion-1 {
            flex: 1;
            min-width: 600px;
        }

        /* Sección 2: Tabla de Miembros */
        .seccion-2 {
            flex: 1;
            min-width: 700px;
        }

        /* Estilos para cajas de contenido */
        .content-box {
            background: linear-gradient(135deg, #111 0%, #222 100%);
            border: 2px solid #ffcc00;
            border-radius: 10px;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(255, 204, 0, 0.5);
            transition: all 0.3s ease;
        }

        .content-box:hover {
            box-shadow: 0 0 30px rgba(255, 204, 0, 0.8);
            transform: translateY(-5px);
        }

        .box-header {
            background: linear-gradient(90deg, #ff3333 0%, #ffcc00 50%, #ff3333 100%);
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .box-title {
            color: white;
            font-size: 1.4rem;
            font-weight: bold;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.7);
        }

        .box-icon {
            font-size: 1.5rem;
        }

        .box-content {
            padding: 25px;
            background-color: rgba(0, 0, 0, 0.7);
        }

        /* Estilos para las tablas de eventos */
        .eventos-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .eventos-table th {
            background: linear-gradient(90deg, #ff3333 0%, #ffcc00 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ffcc00;
        }

        .eventos-table td {
            padding: 12px 15px;
            border: 1px solid #333;
            color: #ddd;
        }

        .eventos-table tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .eventos-table tr:hover {
            background-color: rgba(255, 204, 0, 0.1);
        }

        .trophy-icon {
            color: #ffcc00;
            font-size: 1.2rem;
            margin-right: 5px;
        }

        .event-date {
            color: #ff3333;
            font-weight: bold;
        }

        .event-status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .status-completed {
            background-color: rgba(0, 100, 0, 0.3);
            color: #4CAF50;
            border: 1px solid #4CAF50;
        }

        .status-upcoming {
            background-color: rgba(255, 204, 0, 0.3);
            color: #ffcc00;
            border: 1px solid #ffcc00;
        }

        .status-ongoing {
            background-color: rgba(255, 51, 51, 0.3);
            color: #ff3333;
            border: 1px solid #ff3333;
        }

        /* Galería de imágenes */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #ff3333;
            transition: all 0.3s ease;
            height: 180px;
        }

        .gallery-item:hover {
            transform: scale(1.05);
            border-color: #ffcc00;
            box-shadow: 0 0 15px rgba(255, 204, 0, 0.7);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .image-label {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.8);
            color: #ffcc00;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: bold;
            text-align: center;
        }

        /* Tabla deslizable de miembros */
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

        /* Footer */
        footer {
            background-color: #000;
            border-top: 3px solid #ff3333;
            border-bottom: 3px solid #ffcc00;
            padding: 30px 20px;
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

        @media (max-width: 1200px) {
            .main-container {
                flex-direction: column;
            }
            
            .seccion-1,
            .seccion-2 {
                min-width: 100%;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 50px 20px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .scroll-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .scroll-btn {
                width: 200px;
                justify-content: center;
            }
            
            .gallery {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero">
        <h1>COBRA KAI DOJO</h1>
        <p>¡STRIKE FIRST, STRIKE HARD, NO MERCY! - Sistema de Gestión de Miembros y Eventos</p>
    </div>

    <!-- Contenedor Principal -->
    <div class="main-container">
        <!-- Sección 1: Eventos, Torneos y Premios -->
        <div class="seccion-1">
            <!-- Caja: Próximos Eventos -->
            <div class="content-box">
                <div class="box-header">
                    <span class="box-icon">📅</span>
                    <h2 class="box-title">PRÓXIMOS EVENTOS Y TORNEOS</h2>
                </div>
                <div class="box-content">
                    <table class="eventos-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Evento</th>
                                <th>Ubicación</th>
                                <th>Estado</th>
                                <th>Premio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="event-date">15/03/2024</td>
                                <td>Torneo All Valley 2024</td>
                                <td>Reseda, California</td>
                                <td><span class="event-status status-upcoming">PRÓXIMO</span></td>
                                <td><span class="trophy-icon">🏆</span> $10,000</td>
                            </tr>
                            <tr>
                                <td class="event-date">22/04/2024</td>
                                <td>Exhibición Cobra Kai Dojo</td>
                                <td>Dojo Cobra Kai</td>
                                <td><span class="event-status status-upcoming">PRÓXIMO</span></td>
                                <td><span class="trophy-icon">🥇</span> Trofeo Honor</td>
                            </tr>
                            <tr>
                                <td class="event-date">10/05/2024</td>
                                <td>Campeonato Juvenil</td>
                                <td>Los Angeles Sports Center</td>
                                <td><span class="event-status status-upcoming">PRÓXIMO</span></td>
                                <td><span class="trophy-icon">🏅</span> Medallas</td>
                            </tr>
                            <tr>
                                <td class="event-date">05/02/2024</td>
                                <td>Torneo Invierno 2024</td>
                                <td>San Fernando Valley</td>
                                <td><span class="event-status status-completed">COMPLETADO</span></td>
                                <td><span class="trophy-icon">🏆</span> $5,000</td>
                            </tr>
                            <tr>
                                <td class="event-date">20/01/2024</td>
                                <td>Exhibición Apertura</td>
                                <td>Dojo Cobra Kai</td>
                                <td><span class="event-status status-completed">COMPLETADO</span></td>
                                <td><span class="trophy-icon">🎖️</span> Diplomas</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Caja: Premios y Trofeos -->
            <div class="content-box">
                <div class="box-header">
                    <span class="box-icon">🏆</span>
                    <h2 class="box-title">PREMIOS Y TROFEOS GANADOS</h2>
                </div>
                <div class="box-content">
                    <table class="eventos-table">
                        <thead>
                            <tr>
                                <th>Año</th>
                                <th>Torneo</th>
                                <th>Categoría</th>
                                <th>Ganador</th>
                                <th>Premio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>2023</td>
                                <td>All Valley Tournament</td>
                                <td>Juvenil Masculino</td>
                                <td>Miguel Diaz</td>
                                <td><span class="trophy-icon">🏆</span> 1er Lugar</td>
                            </tr>
                            <tr>
                                <td>2023</td>
                                <td>All Valley Tournament</td>
                                <td>Juvenil Femenino</td>
                                <td>Tory Nichols</td>
                                <td><span class="trophy-icon">🥈</span> 2do Lugar</td>
                            </tr>
                            <tr>
                                <td>2022</td>
                                <td>California Championship</td>
                                <td>Adultos</td>
                                <td>Johnny Lawrence</td>
                                <td><span class="trophy-icon">🥇</span> Oro</td>
                            </tr>
                            <tr>
                                <td>2022</td>
                                <td>West Coast Open</td>
                                <td>Equipos</td>
                                <td>Cobra Kai Team</td>
                                <td><span class="trophy-icon">🏅</span> Campeones</td>
                            </tr>
                            <tr>
                                <td>2021</td>
                                <td>Valley Showdown</td>
                                <td>Novatos</td>
                                <td>Robby Keene</td>
                                <td><span class="trophy-icon">🥉</span> 3er Lugar</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Caja: Galería de Eventos -->
            <div class="content-box">
                <div class="box-header">
                    <span class="box-icon">📸</span>
                    <h2 class="box-title">GALERÍA DE EVENTOS</h2>
                </div>
                <div class="box-content">
                    <div class="gallery">
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1594736797933-d0ea3ff8cdd9?w=400&h=300&fit=crop" alt="Torneo All Valley">
                            <div class="image-label">All Valley 2023</div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1546519638-68e109498ffc?w=400&h=300&fit=crop" alt="Entrenamiento Dojo">
                            <div class="image-label">Entrenamiento</div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1600861194947-8e5dbf8f85c1?w=400&h=300&fit=crop" alt="Premiación">
                            <div class="image-label">Ceremonia Premios</div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1594737625785-88d5c6d0b5cf?w=400&h=300&fit=crop" alt="Demostración">
                            <div class="image-label">Demostración</div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1544465544-1b71aee9dfa3?w=400&h=300&fit=crop" alt="Trofeos">
                            <div class="image-label">Trofeos Ganados</div>
                        </div>
                        <div class="gallery-item">
                            <img src="https://images.unsplash.com/photo-1617802690997-4d0f1c9d9b4b?w=400&h=300&fit=crop" alt="Equipo Cobra Kai">
                            <div class="image-label">Equipo Completo</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Caja: Demostraciones Programadas -->
            <div class="content-box">
                <div class="box-header">
                    <span class="box-icon">🥋</span>
                    <h2 class="box-title">DEMOSTRACIONES PROGRAMADAS</h2>
                </div>
                <div class="box-content">
                    <table class="eventos-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Demostración</th>
                                <th>Instructor</th>
                                <th>Nivel</th>
                                <th>Lugar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="event-date">28/03/2024</td>
                                <td>Técnicas Avanzadas</td>
                                <td>Johnny Lawrence</td>
                                <td>Avanzado</td>
                                <td>Dojo Principal</td>
                            </tr>
                            <tr>
                                <td class="event-date">05/04/2024</td>
                                <td>Defensa Personal</td>
                                <td>Miguel Diaz</td>
                                <td>Intermedio</td>
                                <td>Gimnasio Central</td>
                            </tr>
                            <tr>
                                <td class="event-date">12/04/2024</td>
                                <td>Katas Tradicionales</td>
                                <td>Sensei Kim</td>
                                <td>Todos</td>
                                <td>Salón de Artes</td>
                            </tr>
                            <tr>
                                <td class="event-date">19/04/2024</td>
                                <td>Sparring Libre</td>
                                <td>Robby Keene</td>
                                <td>Competitivo</td>
                                <td>Dojo Cobra Kai</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sección 2: SOLO Tabla de Miembros (sin formularios ni botones) -->
        <div class="seccion-2">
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
                    die("<div class='content-box'><div class='box-content'><div style='color:#ff3333; text-align:center; padding:20px;'>Error de conexión a la base de datos</div></div></div>");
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
                        echo "<div class='content-box'><div class='box-content'><div style='color:#ff3333; text-align:center; padding:20px;'>Error creando tabla de miembros</div></div></div>";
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
                                ('Tory Nichols', 'tory@cobrakai.com', '555-0104', '2004-09-05', 'Azul'),
                                ('Hawk (Eli Moskowitz)', 'hawk@cobrakai.com', '555-0105', '2005-01-20', 'Negro'),
                                ('Demetri', 'demetri@cobrakai.com', '555-0106', '2005-06-15', 'Verde'),
                                ('Johnny Lawrence', 'johnny@cobrakai.com', '555-0107', '1967-11-17', 'Negro'),
                                ('Sensei Kim Da-Eun', 'kim@cobrakai.com', '555-0108', '1980-08-30', 'Negro')";
                        
                        mysqli_query($conn, $sql);
                    }
                } else {
                    echo "<div class='content-box'><div class='box-content'><div style='color:#ff3333; text-align:center; padding:20px;'>Error creando base de datos</div></div></div>";
                }
            }

            // Obtener todos los miembros para la tabla
            $sql = "SELECT * FROM miembros ORDER BY fecha_inscripcion DESC";
            $result = mysqli_query($conn, $sql);
            $total_miembros = mysqli_num_rows($result);
            ?>

            <!-- Tabla de miembros SOLO LECTURA -->
            <div class="content-box">
                <div class="box-header">
                    <span class="box-icon">👥</span>
                    <h2 class="box-title">MIEMBROS DE COBRA KAI</h2>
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
                                    <th>INSCRIPCIÓN</th>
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
                                    <td><?php echo date('d/m/Y', strtotime($row['fecha_inscripcion'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Controles de desplazamiento -->
                    <div class="scroll-controls">
                        <button class="scroll-btn" onclick="scrollTable(-200)">
                            ← DESPLAZAR IZQUIERDA
                        </button>
                        <button class="scroll-btn" onclick="scrollTable(200)">
                            DESPLAZAR DERECHA →
                        </button>
                    </div>
                    
                    <div class="member-count">
                        🐍 TOTAL DE MIEMBROS: <strong><?php echo $total_miembros; ?></strong>
                    </div>
                    <?php else: ?>
                    <div class="empty-message">
                        <p>¡NO HAY MIEMBROS INSCRITOS!</p>
                        <p style="font-size: 1rem; margin-top: 10px; color: #ff3333;">
                            Base de datos vacía
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php
            // Cerrar conexión
            mysqli_close($conn);
            ?>

            <!-- Estadísticas del Dojo -->
            <div class="content-box">
                <div class="box-header">
                    <span class="box-icon">📊</span>
                    <h2 class="box-title">ESTADÍSTICAS DEL DOJO</h2>
                </div>
                <div class="box-content">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <div style="text-align: center; padding: 20px; background: rgba(255, 51, 51, 0.2); border-radius: 10px; border: 1px solid #ff3333;">
                            <div style="font-size: 2.5rem; color: #ff3333;"><?php echo $total_miembros; ?></div>
                            <div style="font-weight: bold; color: #ffcc00;">MIEMBROS ACTIVOS</div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: rgba(255, 204, 0, 0.2); border-radius: 10px; border: 1px solid #ffcc00;">
                            <div style="font-size: 2.5rem; color: #ffcc00;">8</div>
                            <div style="font-weight: bold; color: #ff3333;">TROFEOS GANADOS</div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: rgba(0, 255, 0, 0.2); border-radius: 10px; border: 1px solid #4CAF50;">
                            <div style="font-size: 2.5rem; color: #4CAF50;">5</div>
                            <div style="font-weight: bold; color: #ffcc00;">EVENTOS 2024</div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: rgba(0, 150, 255, 0.2); border-radius: 10px; border: 1px solid #0066ff;">
                            <div style="font-size: 2.5rem; color: #0066ff;">3</div>
                            <div style="font-weight: bold; color: #ff3333;">INSTRUCTORES</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información del Dojo -->
            <div class="content-box">
                <div class="box-header">
                    <span class="box-icon">🏛️</span>
                    <h2 class="box-title">INFORMACIÓN DEL DOJO</h2>
                </div>
                <div class="box-content">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                        <div>
                            <h3 style="color: #ffcc00; margin-bottom: 10px;">📍 UBICACIÓN</h3>
                            <p style="color: #ddd;">Reseda, California</p>
                            <p style="color: #ddd;">Calle Principal #123</p>
                        </div>
                        <div>
                            <h3 style="color: #ffcc00; margin-bottom: 10px;">🕒 HORARIOS</h3>
                            <p style="color: #ddd;">Lunes a Viernes: 4 PM - 8 PM</p>
                            <p style="color: #ddd;">Sábados: 9 AM - 12 PM</p>
                        </div>
                        <div>
                            <h3 style="color: #ffcc00; margin-bottom: 10px;">📞 CONTACTO</h3>
                            <p style="color: #ddd;">Tel: (555) COBRA-KAI</p>
                            <p style="color: #ddd;">Email: info@cobrakai.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 ™ Cobra Kai Dojo 🐍🥋🔥 | "Strike First, Strike Hard, No Mercy!"</p>
        <p style="margin-top: 10px; font-size: 1rem;">Sistema de Visualización de Miembros y Eventos</p>
    </footer>

    <script>
        // Función para desplazar la tabla
        function scrollTable(amount) {
            const tableContainer = document.getElementById('tableContainer');
            if (tableContainer) {
                tableContainer.scrollLeft += amount;
            }
        }

        // Desplazamiento con teclado
        document.addEventListener('keydown', function(event) {
            const tableContainer = document.getElementById('tableContainer');
            if (tableContainer) {
                if (event.key === 'ArrowLeft') {
                    tableContainer.scrollLeft -= 100;
                } else if (event.key === 'ArrowRight') {
                    tableContainer.scrollLeft += 100;
                }
            }
        });
    </script>
</body>
</html>