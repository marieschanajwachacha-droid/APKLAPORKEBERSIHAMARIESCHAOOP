<?php
include "koneksi.php";
include "helper.php";

checkAdminOnly();

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if ($aksi == 'tambah') {
    $idsiswa           = $_POST['idsiswa'];
    $idkategori        = $_POST['idkategori'];
    $idlokasi          = $_POST['idlokasi'];
    $iduser            = $_POST['iduser'];
    $deskripsilengkap  = $_POST['deskripsilengkap'];
    
    // Upload foto bukti tanggapan/pengaduan
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "../assets/foto/" . $foto);

    $query = mysqli_query($koneksi, "INSERT INTO tanggapan (idsiswa, idkategori, idlokasi, iduser, deskripsilengkap, foto) 
             VALUES ('$idsiswa', '$idkategori', '$idlokasi', '$iduser', '$deskripsilengkap', '$foto')");

    if ($query) {
        pesan_alert("Tanggapan berhasil dikirim!", "../user/tanggapan.php");
    } else {
        pesan_alert("Gagal mengirim tanggapan!", "../user/tanggapan.php");
    }
}
?>