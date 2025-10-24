<?php
include ('../../conf/config.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "DELETE FROM tb_mahasiswa WHERE id='$id'");
    header('location: ../index.php?page=data-mahasiswa');
} else {
    echo "ID tidak valid.";
}
?>