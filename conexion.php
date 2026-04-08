<?php
$conn = new mysqli("localhost", "root", "password", "empresa");

$result = $conn->query("SELECT * FROM productos");

if ($conn->connect_error) {
	die("Error de conexion: ") . $conn->connect_error);

}
?>
