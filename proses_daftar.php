<?php
include 'koneksi.php';

// Mengamankan data input dari SQL injection
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Periksa apakah username sudah terdaftar
$sql = mysqli_query($koneksi, "SELECT * FROM `akun` WHERE username = '$username'") or die(mysqli_error($koneksi));

if (mysqli_num_rows($sql) == 0) {
    // Jika username belum terdaftar, lakukan registrasi
    $input_akun = "INSERT INTO `akun` (`username`, `password`, `level`) VALUES ('$username', '$password', '3');";
    $input_murid = "INSERT INTO `murid` (`nisn`, `nama_murid`, `kota`, `jenkel`, `agama`, `jurusan`, `kelas`) VALUES ('$_POST[Nisn]', '$_POST[Nama_Murid]', '$_POST[Kota]', '$_POST[Jenis_Kelamin]', '$_POST[Agama]', '$_POST[Jurusan]', '$_POST[Kelas]');";

    if (mysqli_query($koneksi, $input_akun) && mysqli_query($koneksi, $input_murid)) {
        echo ("<SCRIPT LANGUAGE='JavaScript'>
                window.alert('Berhasil Registrasi')
                window.location.href='index.php';
            </SCRIPT>");
    } else {
        echo ("<SCRIPT LANGUAGE='JavaScript'>
                window.alert('Registrasi Gagal')
                window.location.href='index.php';
            </SCRIPT>");
    }
} else {
    // Jika username sudah terdaftar
    echo ("<SCRIPT LANGUAGE='JavaScript'>
            window.alert('Registrasi Gagal, Username sudah Terdaftar')
            window.location.href='index.php';
        </SCRIPT>");
}

// Tutup koneksi setelah penggunaan
mysqli_close($koneksi);
?>

