<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT gambar FROM items WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if ($data) {
    if (file_exists('uploads/' . $data['gambar'])) {
        unlink('uploads/' . $data['gambar']);
    }
    mysqli_query($conn, "DELETE FROM items WHERE id = $id");
}

header("Location: list.php?msg=deleted");
exit;
?>