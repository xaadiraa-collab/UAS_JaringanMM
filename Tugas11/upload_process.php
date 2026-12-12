<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        $errCode = $_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE;
        die("Gagal menerima file upload (kode error: " . (int) $errCode . "). Pastikan ukuran file tidak melebihi batas server.");
    }

    $namaFileAsli = $_FILES['gambar']['name'];
    $tmpName      = $_FILES['gambar']['tmp_name'];
    $namaFileBaru = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($namaFileAsli));

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $targetPath = $uploadDir . '/' . $namaFileBaru;
    if (move_uploaded_file($tmpName, $targetPath)) {
        $stmt = $conn->prepare("INSERT INTO items (judul, deskripsi, gambar) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $judul, $deskripsi, $namaFileBaru);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: list.php?msg=uploaded");
                exit;
            }
            $err = $stmt->error;
            $stmt->close();
            die("Error database: " . $err);
        }
        die("Error database: " . $conn->error);
    }

    echo "Gagal mengupload file ke folder uploads/. Pastikan folder memiliki izin tulis.";
}
?>
