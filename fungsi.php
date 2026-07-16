<?php
// session_start(); // Pastikan session_start ada di sini jika fungsi butuh $_SESSION
require_once "koneksi.php";

function buatAkun($data){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? '')));
    $password = mysqli_real_escape_string($koneksi, $data['password'] ?? '');
    $email = strtolower(trim(mysqli_real_escape_string($koneksi, $data['email'] ?? '')));
    $peran = strtolower(trim(mysqli_real_escape_string($koneksi, $data['peran'] ?? 'pelamar')));

    if ($username === '' || $password === '' || $email === '') {
        return 0;
    }

    $queryCekUser = "SELECT username FROM tb_user WHERE username = '$username'";
    $cekUser = mysqli_query($koneksi, $queryCekUser);

    if (mysqli_num_rows($cekUser) != 0) {
        return -1;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $queryBuatAkun = "INSERT INTO tb_user (username, password, email, peran)
                      VALUES ('$username', '$passwordHash', '$email', '$peran')";

    mysqli_query($koneksi, $queryBuatAkun);

    return mysqli_affected_rows($koneksi) > 0 ? 1 : 0;
}

// fungsi untuk mengambil data pendaftar dan wali sesuai username
function tampilPendaftar($username){
    global $koneksi;

    $username = mysqli_real_escape_string($koneksi, $username ?? '');
    $query = "SELECT r.*, w.namaAyah, w.pekerjaanAyah, w.penghasilanAyah, w.namaIbu, w.pekerjaanIbu, w.penghasilanIbu, w.telponWali
              FROM tb_registrasi r
              LEFT JOIN tbl_wali w ON r.username = w.username
              WHERE r.username = '$username'
              LIMIT 1";

    $result = mysqli_query($koneksi, $query);
    if (!$result || mysqli_num_rows($result) === 0) {
        return [];
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function editRegistrasi($data){
    global $koneksi;

    $idRegistrasi = (int) ($data['idRegistrasi'] ?? 0);
    $username = mysqli_real_escape_string($koneksi, $data['username'] ?? '');
    $namaDepan = mysqli_real_escape_string($koneksi, $data['namaDepan'] ?? '');
    $namaBelakang = mysqli_real_escape_string($koneksi, $data['namaBelakang'] ?? '');
    $tempatLahir = mysqli_real_escape_string($koneksi, $data['tempatLahir'] ?? '');
    $tglLahir = mysqli_real_escape_string($koneksi, $data['tglLahir'] ?? '');
    $jenisKelamin = mysqli_real_escape_string($koneksi, $data['jenisKelamin'] ?? '');
    $nisn = mysqli_real_escape_string($koneksi, $data['nisn'] ?? '');
    $agama = mysqli_real_escape_string($koneksi, $data['agama'] ?? '');
    $sekolahAsal = mysqli_real_escape_string($koneksi, $data['sekolahAsal'] ?? '');
    $alamat = mysqli_real_escape_string($koneksi, $data['alamat'] ?? '');
    $telpon = mysqli_real_escape_string($koneksi, $data['telpon'] ?? '');
    $namaAyah = mysqli_real_escape_string($koneksi, $data['namaAyah'] ?? '');
    $pekerjaanAyah = mysqli_real_escape_string($koneksi, $data['pekerjaanAyah'] ?? '');
    $penghasilanAyah = mysqli_real_escape_string($koneksi, $data['penghasilanAyah'] ?? '');
    $namaIbu = mysqli_real_escape_string($koneksi, $data['namaIbu'] ?? '');
    $pekerjaanIbu = mysqli_real_escape_string($koneksi, $data['pekerjaanIbu'] ?? '');
    $penghasilanIbu = mysqli_real_escape_string($koneksi, $data['penghasilanIbu'] ?? '');
    $telponWali = mysqli_real_escape_string($koneksi, $data['telponWali'] ?? '');

    if ($idRegistrasi <= 0 || $username === '') {
        return 0;
    }

    $queryRegistrasi = "UPDATE tb_registrasi SET
        namaDepan = '$namaDepan',
        namaBelakang = '$namaBelakang',
        tempatLahir = '$tempatLahir',
        tglLahir = '$tglLahir',
        jenisKelamin = '$jenisKelamin',
        nisn = '$nisn',
        agama = '$agama',
        sekolahAsal = '$sekolahAsal',
        alamat = '$alamat',
        telpon = '$telpon'
        WHERE idRegistrasi = $idRegistrasi AND username = '$username'";

    $resultRegistrasi = mysqli_query($koneksi, $queryRegistrasi);
    if (!$resultRegistrasi) {
        return 0;
    }

    $queryWaliCheck = "SELECT username FROM tbl_wali WHERE username = '$username' LIMIT 1";
    $resultWaliCheck = mysqli_query($koneksi, $queryWaliCheck);

    if ($resultWaliCheck && mysqli_num_rows($resultWaliCheck) > 0) {
        $queryWali = "UPDATE tbl_wali SET
            namaAyah = '$namaAyah',
            pekerjaanAyah = '$pekerjaanAyah',
            penghasilanAyah = '$penghasilanAyah',
            namaIbu = '$namaIbu',
            pekerjaanIbu = '$pekerjaanIbu',
            penghasilanIbu = '$penghasilanIbu',
            telponWali = '$telponWali'
            WHERE username = '$username'";
    } else {
        $queryWali = "INSERT INTO tbl_wali (username, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu, telponWali)
            VALUES ('$username', '$namaAyah', '$pekerjaanAyah', '$penghasilanAyah', '$namaIbu', '$pekerjaanIbu', '$penghasilanIbu', '$telponWali')";
    }

    $resultWali = mysqli_query($koneksi, $queryWali);
    if (!$resultWali) {
        return 0;
    }

    return 1;
}

//fungsi cek registasi 
function cekRegistrasi($username){
    global $koneksi;
    
    //cek username sudah isi form atau tidak
    $queryCekRegistrasi = "SELECT username FROM tb_registrasi WHERE username = '$username'";
    $hasilCekRegistrasi = mysqli_query($koneksi, $queryCekRegistrasi);

    if(mysqli_num_rows($hasilCekRegistrasi) != 0){
        return 1;
    }else{
        return 0;
    }
}

function loginUser($data){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? '')));
    $password = $data['password'] ?? '';

    if ($username === '' || $password === '') {
        return null;
    }

    $query = "SELECT * FROM tb_user WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }

    return null;
}

function tambahRegistrasi($data) {
    global $koneksi;

    // Menangkap nilai username dari session (gunakan coalescing operator ?? agar aman jika kosong)
    $username = $_SESSION['username'] ?? ''; 

    // Menangkap data dari formulir wali dengan pengamanan dasar
    $namaAyah = htmlspecialchars($data['namaAyah'] ?? '');
    $pekerjaanAyah = htmlspecialchars($data['pekerjaanAyah'] ?? '');
    $penghasilanAyah = htmlspecialchars($data['penghasilanAyah'] ?? '');
    $namaIbu = htmlspecialchars($data['namaIbu'] ?? '');
    $pekerjaanIbu = htmlspecialchars($data['pekerjaanIbu'] ?? '');
    $penghasilanIbu = htmlspecialchars($data['penghasilanIbu'] ?? '');
    $telponWali = htmlspecialchars($data['telponWali'] ?? '');

    // 1. Nanti query untuk tbl_registrasi akan kita masukkan di sini
    // ...

    // 2. Query untuk memasukkan data orang tua ke tbl_wali
    $queryWali = "INSERT INTO tbl_wali (username, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu, telponWali) 
                  VALUES ('$username', '$namaAyah', '$pekerjaanAyah', '$penghasilanAyah', '$namaIbu', '$pekerjaanIbu', '$penghasilanIbu', '$telponWali')";

    mysqli_query($koneksi, $queryWali);
    
    // Mengembalikan nilai 1 jika berhasil, 0 jika gagal
    return mysqli_affected_rows($koneksi);
    //fungsi edit registrasi
function editRegistrasi($dtedit){
    global $koneksi;
    $username = $dtedit['username'];
    $idRegistrasi = $dtedit['idRegistrasi'];
    $namaDepan = mysqli_real_escape_string($koneksi, $dtedit['namaDepan']);
    $namaBelakang = mysqli_real_escape_string($koneksi, $dtedit['namaBelakang']);
    $tempatLahir = mysqli_real_escape_string($koneksi, $dtedit['tempatLahir']);
    $tglLahir = mysqli_real_escape_string($koneksi, $dtedit['tglLahir']);
    $jenisKelamin = mysqli_real_escape_string($koneksi, $dtedit['jenisKelamin']);
    $nisn = mysqli_real_escape_string($koneksi, $dtedit['nisn']);
    $agama = mysqli_real_escape_string($koneksi, $dtedit['agama']);
    $sekolahAsal = mysqli_real_escape_string($koneksi, $dtedit['sekolahAsal']);
    $alamat = mysqli_real_escape_string($koneksi, $dtedit['alamat']);
    $telpon = mysqli_real_escape_string($koneksi, $dtedit['telpon']);

    //tangkap data orang tua
    $namaAyah = mysqli_real_escape_string($koneksi, $dtedit['namaAyah']);
    $pekerjaanAyah = mysqli_real_escape_string($koneksi, $dtedit['pekerjaanAyah']);
    $penghasilanAyah = mysqli_real_escape_string($koneksi, $dtedit['penghasilanAyah']);
    $namaIbu = mysqli_real_escape_string($koneksi, $dtedit['namaIbu']);
    $pekerjaanIbu = mysqli_real_escape_string($koneksi, $dtedit['pekerjaanIbu']);
    $penghasilanIbu = mysqli_real_escape_string($koneksi, $dtedit['penghasilanIbu']);

    //buat query edit data
    $queryEdit = "UPDATE tbl_registrasi
                 SET namaDepan = '$namaDepan',
                     namaBelakang = '$namaBelakang',
                     tempatLahir = '$tempatLahir',
                     tglLahir = '$tglLahir',
                     jenisKelamin = '$jenisKelamin',
                     nisn = '$nisn',
                     agama = '$agama',
                     sekolahAsal = '$sekolahAsal',
                     alamat = '$alamat',
                     telpon = '$telpon'
                 WHERE username = '$username'";
                 mysqli_query($koneksi, $queryEdit);
    $hasilEdit = mysqli_affected_rows($koneksi);

       
    //ubah data orang tua
    $editOrtu = "UPDATE tbl_orangtua
                SET namaAyah = '$namaAyah',
                    pekerjaanAyah = '$pekerjaanAyah',
                    penghasilanAyah = '$penghasilanAyah',
                    namaIbu = '$namaIbu',
                    pekerjaanIbu = '$pekerjaanIbu',
                    penghasilanIbu = '$penghasilanIbu'
                WHERE idRegistrasi = '$idRegistrasi'";
                mysqli_query($koneksi, $editOrtu);
    $hasilEditOrtu = mysqli_affected_rows($koneksi);

    if($hasilEdit != 1 && $hasilEditOrtu != 1){
        return 0;
    }else{
        return 1;
    }

        
    
}//fungsi hapus pendaftaran
function hapusPendaftaran($username){
    global $koneksi;
    $username = $username;
    
    
    
    //query hapus pendaftaran
    $hapusReg = "DELETE FROM tbl_registrasi WHERE username = '$username'";
                mysqli_query($koneksi, $hapusReg);
    $hasilHapusReg = mysqli_affected_rows($koneksi);  
    
    if($hasilHapusReg == 1){
        return 1;
    }else{
        return 0;
    }
}
}
?>