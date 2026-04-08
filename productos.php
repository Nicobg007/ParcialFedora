<?php
include 'conexion.php';

$sql = "SELECT * FROM productos";
$result = $conn->query($sql);

echo "<h1>Lista de productos</h1>";


while ($row = $result->fetch_assoc()){
	echo "Nombre: " . $row['nombre'] . "<br>";
	echo "Precio: " . $row['precio'] . "<br>";
	echo "Stock: " . $row['stock'] . "<br><hr>";


}
?>
