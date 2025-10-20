<?php
require "connect.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

// TODO: Buat query DELETE untuk menghapus data berdasarkan ID
    $delete_query = "DELETE FROM buku WHERE id = $id";
    mysqli_query($conn, $delete_query);

    // TODO: Tambahkan redirect ke list_buku.php setelah delete berhasil
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: list_buku.php");
    } else {
        echo "
        <script>
            alert('Data gagal dihapus');
            document.location.href = 'list_buku.php';
        </script>
        ";
        exit;
    }
}

mysqli_close($conn);
?>
