<?php

$koneksi = mysqli_connect("localhost", "root", "", "ragitweekly");


function tampildata($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) 
    {
        $rows[] = $row;
    }
    return $rows;
}


function tambahdata($data, $files)
{

    global $koneksi;

    $nama = htmlspecialchars($data["nama"]);
    $nim = htmlspecialchars($data["nim"]);
    $jurusan = htmlspecialchars($data["jurusan"]);
    $email = htmlspecialchars ($data["email"]);
    $nohp = htmlspecialchars ($data["no_hp"]);

    $namafoto = $files["name"];
    $tmpfoto = $files["tmp_name"];

    $newnamefoto = date('dmY_His');

    $path = "asets/images/$namafoto";

    if (move_uploaded_file($tmpfoto, $path))
    {
    $query = "INSERT INTO mahasiswa
        (nama, nim, jurusan, email, no_hp, foto) VALUES
        ('$nama', '$nim', '$jurusan', '$email', '$nohp', '$namafoto')";

    mysqli_query($koneksi,$query);
    }
    return mysqli_affected_rows($koneksi);
}


function hapusdata($id)
{
    global $koneksi;

    $query = "DELETE FROM mahasiswa WHERE id=$id";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}



function ubahdata($data, $id, $file)
{
    global $koneksi;

    $nama = htmlspecialchars($data["nama"]);
    $nim = htmlspecialchars($data["nim"]);
    $jurusan = htmlspecialchars($data["jurusan"]);
    $email = htmlspecialchars($data["email"]);
    $nohp = htmlspecialchars($data["no_hp"]);
    $oldFoto = htmlspecialchars($data["old_foto"]);
    $fotoName = $oldFoto;

    if(isset($file) && $file["error"] === UPLOAD_ERR_OK)
    {
        $uploadDir = "asets/images/";
        $uploadedName = basename($file["name"]);
        $targetFile = $uploadDir . $uploadedName;

        if(move_uploaded_file($file["tmp_name"], $targetFile))
        {
            $fotoName = $uploadedName;
        }
    }

    $query = "UPDATE mahasiswa SET
                nama = '$nama',
                nim = '$nim',
                jurusan = '$jurusan',
                email = '$email',
                no_hp = '$nohp',
                foto = '$fotoName'
            WHERE id=$id";

    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}




function register($data)
{
global $koneksi;

    $username = strtolower(stripslashes($data["username"]));
    $password1 = mysqli_real_escape_string($koneksi, $data["password1"]);
    $password2 = mysqli_real_escape_string($koneksi, $data["password2"]);

    // Cek username sudah ada atau belum
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0)
    {
        echo "<script>
                alert('Username sudah digunakan');
              </script>";
        return false;
    }

    // Cek konfirmasi password
    if($password1 != $password2)
    {
        echo "<script>
                alert('Konfirmasi password tidak sesuai');
              </script>";
        return false;
    }

    // Enkripsi password
    $password_hash = password_hash($password1, PASSWORD_DEFAULT);

    // Simpan ke database
    $query = "INSERT INTO users(username, password)
              VALUES('$username', '$password_hash')";

    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

function login($data)
{
    global $koneksi;

    $username = mysqli_real_escape_string($koneksi, strtolower($data["username"]));
    $password = mysqli_real_escape_string($koneksi, $data["password"]);

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row["password"])) {
            return $row;
        }
    }
    return false;
}

?>