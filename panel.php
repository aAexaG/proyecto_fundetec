<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Usuarios</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #ffe6f9, #f9e6ff, #fce4ec);
            margin: 0;
            padding: 0;
            color: #4a235a;
        }

        header {
            background: #f8bbd0;
            padding: 20px;
            text-align: center;
            color: #880e4f;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(200, 100, 150, 0.2);
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
            background: #fff0f6;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 6px 18px rgba(216, 27, 96, 0.2);
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            color: #ad1457;
            margin-bottom: 15px;
        }

        a.btn {
            display: inline-block;
            background: linear-gradient(135deg, #ff80ab, #d81b60);
            color: white;
            padding: 10px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            margin: 5px;
            transition: all 0.3s;
        }

        a.btn:hover {
            background: linear-gradient(135deg, #f06292, #ad1457);
            transform: scale(1.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(173, 20, 87, 0.15);
        }

        th {
            background: #f48fb1;
            color: #fff;
            text-align: center;
            padding: 12px;
            font-size: 15px;
        }

        td {
            background: #ffffff;
            padding: 12px;
            text-align: center;
            font-size: 14px;
            color: #4a235a;
            border-bottom: 1px solid #f8bbd0;
        }

        tr:hover td {
            background: #fce4ec;
        }

        .acciones a {
            margin: 0 5px;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }

        .editar {
            background: #ba68c8;
        }

        .editar:hover {
            background: #8e24aa;
        }

        .eliminar {
            background: #e57373;
        }

        .eliminar:hover {
            background: #c62828;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<header>🌸 Bienvenida, <?php echo $_SESSION['usuario']; ?> 🌸</header>

<div class="container">
    <a href="agregar.php" class="btn">➕ Agregar nuevo</a>
    <a href="logout.php" class="btn">🚪 Cerrar sesión</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
        <?php
        $sql = "SELECT id, nombre, email FROM usuarios";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['nombre']."</td>
                    <td>".$row['email']."</td>
                    <td class='acciones'>
                        <a href='editar.php?id=".$row['id']."' class='editar'>✏️ Editar</a>
                        <a href='eliminar.php?id=".$row['id']."' class='eliminar' onclick=\"return confirm('¿Seguro que quieres eliminar este registro?');\">🗑 Eliminar</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
