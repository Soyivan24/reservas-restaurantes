<?php
include 'conexion.php';
include 'verificar_rol.php';

$sql = "SELECT id, nombre, direccion, imagen_path, descripcion, horario FROM restaurantes ORDER BY id DESC";
$res = $conn->query($sql);

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $nombreEncoded = urlencode($row['nombre']);
        
        // Procesar imagen
        if (!empty($row['imagen_path']) && file_exists('../' . $row['imagen_path'])) {
            $img = "<img src='{$row['imagen_path']}' alt='{$row['nombre']}' style='width:100%; height:200px; object-fit:cover; border-radius:10px;'>";
        } else {
            $img = "<img src='Recursos/Imagenes/placeholder.jpg' alt='Sin imagen' style='width:100%; height:200px; object-fit:cover; border-radius:10px;'>";
        }

        echo "<a href='../reserva_facil/html/restaurante.php?restaurante={$nombreEncoded}' style='text-decoration: none; color: inherit;'>
                <div class='restaurant-card' style='border: 1px solid #ddd; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: 16px; transition: transform 0.3s ease;'>
                    $img
                    <div class='restaurant-info' style='padding: 16px; background-color: white;'>
                        <h3 style='margin: 0 0 8px; color: #333;'>{$row['nombre']}</h3>
                        <p style='margin: 0; color: #777; font-size: 14px;'>📍 {$row['direccion']}</p>
                        <p style='margin: 8px 0 0; color: #555; font-size: 13px;'>🕒 {$row['horario']}</p>
                        <p style='margin: 8px 0 0; color: #444; font-size: 13px;'>{$row['descripcion']}</p>
                    </div>
                </div>
              </a>";
    }
} else {
    echo "<p>No hay restaurantes disponibles.</p>";
}

$conn->close();
