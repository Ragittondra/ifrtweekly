<?php
    session_start();
    require "fungsi.php";

    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    $id = $_GET["id"];

    if(hapusdata($id) > 0)
    {
        echo "<script>
            alert ('Data Berhasil Dihapus!');
            window.location.href='mahasiswa.php';
            </script>
            ";
    }

    else
    {
        echo "<script>
        alert ('Data Gagal Dihapus!');
        window.location.href='mahasiswa.php';
        </script>
        ";
    }


?>