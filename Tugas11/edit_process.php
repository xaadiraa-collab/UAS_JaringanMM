<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = (int)$_POST['id'];
    $judul      = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambarLama = $_POST['gambar_lama'];

    if (!empty($_FILES['gambar']['name'])) {
        $namaFileAsli = $_FILES['gambar']['name'];
        $tmpName      = $_FILES['gambar']['tmp_name'];
        $namaFileBaru = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($namaFileAsli));

        if (move_uploaded_file($tmpName, 'uploads/' . $namaFileBaru)) {
            if (file_exists('uploads/' . $gambarLama)) {
                unlink('uploads/' . $gambarLama);
            }
            $query = "UPDATE items SET judul='$judul', deskripsi='$deskripsi', gambar='$namaFileBaru' WHERE id=$id";
        } else {
            die("Gagal mengupload file baru.");
        }
    } else {
        $query = "UPDATE items SET judul='$judul', deskripsi='$deskripsi' WHERE id=$id";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: list.php?msg=updated");
        exit;
    } else {
        echo "Error update: " . mysqli_error($conn);
    }
}
?>