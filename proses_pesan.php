<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon       = mysqli_real_escape_string($conn, $_POST['telepon']);
    $metode_pesan  = $_POST['metode_pesan'];
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $metode_bayar  = $_POST['metode_bayar'];
    
    // Generate Nomor Pesanan Unik otomatis (Contoh: PJ-20260615-RANDOM)
    $tanggal       = date('Ymd');
    $nomor_pesanan = "PJ-" . $tanggal . "-" . rand(100, 999);
    
    // Skenario awal: Masukkan data pesanan utama (total harga di-set default dulu untuk simulasi)
    $total_harga   = 0; 
    $status_bayar  = "Belum Dibayar";
    $status_pesan  = "Menunggu Konfirmasi";

    // 1. Simpan data pelanggan tiruan ke tabel user sementara (atau langsung simpan detail di tabel order)
    // Untuk simplifikasi pengujian tanpa sistem login penuh:
    $sql = "INSERT INTO orders (nomor_pesanan, tanggal_pesanan, metode_pemesanan, metode_pembayaran, status_pembayaran, status_pesanan, total_harga) 
            VALUES ('$nomor_pesanan', NOW(), '$metode_pesan', '$metode_bayar', '$status_bayar', '$status_pesan', '$total_harga')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Pesanan Sukses Dibuat! Nomor Pesanan Anda: $nomor_pesanan');
                window.location.href='index.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>