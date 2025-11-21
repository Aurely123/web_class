<?php
include "koneksi.php";
if (isset($_POST['send'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $komentar = $_POST['comment'];
    $sql = mysqli_query($koneksi, "INSERT INTO komentar VALUES('', '$name', '$email', '$komentar')" );
    echo "<script>alert('komenatar berhasil di tambahkan'); window.location.href='index.php';</script>";
}
?>