<?php
require "./connect.php";

if (isset($_POST["update"])) {
    $id = $_POST["id"];

    $judul = $_POST["judul"];
    $penulis = $_POST["penulis"];
    $penerbit = $_POST["penerbit"];
    $tahun_terbit = $_POST["tahun_terbit"];
    $genre = $_POST["genre"];
    $jumlah_halaman = $_POST["jumlah_halaman"];
    $stok = $_POST["stok"];

    // TODO: Buat query UPDATE untuk memperbarui data buku berdasarkan ID
    // Contoh:
    $query = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', 
              tahun_terbit=$tahun_terbit, genre='$genre', jumlah_halaman=$jumlah_halaman, stok=$stok 
              WHERE id=$id";

    // TODO: Cek keberhasilan update dengan mysqli_affected_rows($conn)
    $test = mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        header("Location: list_buku.php");
    } else {
        echo "
        <script>
            alert('Data gagal diperbarui');
            document.location.href = 'list_buku.php';
        </script>
        ";
        exit;
    }
}
?>
