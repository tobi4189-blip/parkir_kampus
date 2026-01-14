<?php
include 'db.php';

$id_kendaraan = $_POST['id_kendaraan'];
$foto_masuk = 'foto_masuk.png';

mysqli_query($conn, "CALL sp_cek_in_parkir($id_kendaraan, '$foto_masuk')");
mysqli_next_result($conn);

header("Location: index.php");
?>