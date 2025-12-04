<?php
require_once __DIR__ . '/../config/conexion.php';


$sede_id = $_SESSION['usuario']['sede_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula     = $_POST["cedula"];
    $nombre     = $_POST["nombre"];
    $apellido   = $_POST["apellido"];

    // =========================================
    // 🔍 CONSULTAR GRUPO SEGÚN LA CÉDULA
    // =========================================
    $sqlGrupo = "SELECT grupo FROM personas_agencia WHERE cedula = ?";
    $stmtGrupo = $conn->prepare($sqlGrupo);
    $stmtGrupo->bind_param("s", $cedula);
    $stmtGrupo->execute();
    $resultGrupo = $stmtGrupo->get_result();
    $grupo = ($resultGrupo->num_rows > 0) ? $resultGrupo->fetch_assoc()['grupo'] : "SIN GRUPO";

    echo "<script>alert('✔ GRUPO DETECTADO: $grupo');</script>";

    // =========================================
    // 📍 DATOS DEL FORMULARIO
    // =========================================
    $tipo_cafe  = $_POST["tipo_cafe"];
    $peso       = $_POST["peso"];
    $valor_kilo = $_POST["valor_kilo"];

    // =========================================
    // 📌 GENERAR FACTURA ÚNICA
    // =========================================
    $factura = uniqid("FAC_");

    // =========================================
    // 🔁 INSERTAR TODOS LOS PRODUCTOS
    // =========================================
    $sql = "INSERT INTO compras_cafe 
            (cedula, nombre, apellido, tipo_cafe, peso, valor_kilo, total, fecha, sede_id, grupo, factura)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $sede_id = $_SESSION['usuario']['sede_id'];

    foreach ($tipo_cafe as $i => $cafe) {
        $total = $peso[$i] * $valor_kilo[$i];

        // 🔧 CORREGIDO: 11 parámetros → 11 tipos
       $stmt->bind_param(
    "ssssdddiss",
    $cedula,
    $nombre,
    $apellido,
    $cafe,
    $peso[$i],
    $valor_kilo[$i],
    $total,
    $sede_id,
    $grupo,
    $factura
);

        $stmt->execute();
    }

    echo "<script>
            alert('✔ Compras registradas correctamente');
            window.location.href='../admin/ticket.php?factura=$factura';
          </script>";
}

$conn->close();
?>

<!-- =========================================
🧾 FORMULARIO HTML
========================================= -->

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de Compra de Café</title>
<link rel="icon" type="image/png" href="../assets/img/coffe1.png">
<a href="../admin/panelA.php" style="
    background:#2B5C8A;
    color:white;
    padding:10px 18px;
    border-radius:6px;
    font-weight:bold;
    text-decoration:none;
    display:inline-block;
    margin-bottom:20px;
">⬅ Volver al Panel Principal</a>
<style>
    body { font-family: Arial; padding: 20px; background: #f4f4f4; }
    h2 { color: #2B5C8A; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input, select { padding: 8px; width: 300px; border: 1px solid #ccc; border-radius: 5px; }

    table {
        margin-top: 20px;
        border-collapse: collapse;
        width: 80%;
        background: white;
    }
    th, td {
        padding: 8px;
        border: 1px solid #ccc;
    }

    button {
        margin-top: 20px; padding: 12px 20px; background: green; color: white;
        border: none; cursor: pointer; border-radius: 5px;
    }
</style>
</head>

<body>

<h2>☕ Registrar Compra de Café</h2>

<form method="POST">

    <label>Cédula</label>
    <input type="text" name="cedula" required>

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Apellido</label>
    <input type="text" name="apellido" required>


    <!-- =========================================
    📌 TABLA DE PRODUCTOS DINÁMICOS
    ========================================= -->
    <table id="productosTable">
        <tr>
            <th>Tipo de Café</th>
            <th>Peso (kg)</th>
            <th>Valor por Kilo ($)</th>
            <th>Acción</th>
        </tr>

        <tr>
            <td>
                <select name="tipo_cafe[]" required>
                    <option value="" selected disabled>Seleccione</option>
                    <option value="R">R</option>
                    <option value="P1">P1</option>
                    <option value="St1">St1</option>
                    <option value="St2">St2</option>
                    <option value="Cacao">Cacao</option>
                </select>
            </td>
            <td><input type="number" step="0.01" name="peso[]" required></td>
            <td><input type="number" step="0.01" name="valor_kilo[]" required></td>
            <td><button type="button" onclick="eliminarFila(this)">❌</button></td>
        </tr>
    </table>

    <button type="button" onclick="agregarFila()">➕ Agregar Producto</button>

    <br><br>
    <button type="submit">💾 Guardar Compra</button>

</form>

<script>
function agregarFila() {
    const tabla = document.getElementById("productosTable");
    const fila = tabla.insertRow();
    fila.innerHTML = `
        <td>
            <select name="tipo_cafe[]" required>
                <option value="" selected disabled>Seleccione</option>
                <option value="R">R</option>
                <option value="P1">P1</option>
                <option value="St1">St1</option>
                <option value="St2">St2</option>
                <option value="Cacao">Cacao</option>
            </select>
        </td>
        <td><input type="number" step="0.01" name="peso[]" required></td>
        <td><input type="number" step="0.01" name="valor_kilo[]" required></td>
        <td><button type="button" onclick="eliminarFila(this)">❌</button></td>
    `;
}

function eliminarFila(btn) {
    btn.parentNode.parentNode.remove();
}
</script>

</body>
</html>
