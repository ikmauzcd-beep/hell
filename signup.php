<?php
include('inc_header.php');
#pemboleh ubah untuk menyimpan input pengguna
$idpengguna=$nama=$error='';

if(isset($_POST['idpengguna']) && isset($_POST['katalaluan'])){

  $idpengguna=trim($_POST['idpengguna']);
  $katalaluan=trim( $_POST['katalaluan']);
  $nama=trim($_POST['nama']);
  #semak supaya semua maklumat sudah diisi (tidak empty)
  if(empty($idpengguna)||empty($nama)||empty($katalaluan)){
    $error .= "Sila isi semua ruang di borang pendaftaran.";
  }
  #semak supaya idpengguna tiada simbol khas
  if(preg_match('/[^a-zA-Z0-9]+/',$idpengguna)){
  $error .= "ID pengguna tidak boleh menggunakan simbol.";
  }
  #Dapatkan bilangan aksara idpengguna
  $panjang_idpengguna= strlen($idpengguna);
  $panjang_kataluan=strlen($katalaluan);
  #had atas untuk panjang idpengguna
  if($panjang_idpengguna>12){
    $error .= "ID pengguna terlalu panjang.Maksima 12 aksara.";
  }  
  #had bawah untuk panjang idpengguna
  if($panjang_idpengguna<4){
    $error .= "ID pengguna terlalu pendek.Minima 4 aksara.";
  }
  #had bawah untuk katalaluan
  if($panjang_kataluan<6){
    $error .= "Katalaluan terlalu pendek.Minima 6 aksara.";
  }

  #Semak jika idpengguna sudah wujud dalam database
  $sql= "SELECT * FROM pengguna WHERE idpengguna='$idpengguna' LIMIT 1";
  $result = query($db,$sql);

  if(mysqli_num_rows($result)> 0){
    $error .= "ID Pengguna ($idpengguna) sudah digunakan,sila gunakan yang lain.";
  }
  #Jika tiada error,teruskan pendaftaran
  if(empty($error)){
  $sql= "INSERT INTO pengguna(idpengguna,katalaluan,nama,tahap)
  VALUES('$idpengguna','$katalaluan','$nama','pengguna')";
  $result = query($db,$sql);

  exit("<script>alert('Pendaftaran berjaya.Sila Log Masuk');
    window .location.replace('login.php');</script>");

  }else{
    echo "<script>alert('$error');</script>";
  }
}  
?>




<h2>Daftar Akaun</h2>
<form method="POST" action = "signup.php" class="w-50 m-auto">

<div class="mb-3">
  <label class="form-label mt-2">ID pengguna (Username/NoTel/NO.KP)</label>
  <input class="form-control" type="text" name="idpengguna"
  data-bs-toggle="tooltop" data-bs-placement="top" title="ID pengguna untuk log masuk."
  value='<?php echo $idpengguna; ?>' required >
</div>

<div class="mb-3">
  <label class="form-label mt-2">Katalaluan</label>
  <input class="form-control" type="password" name="katalaluan" value='' required>
</div>

<div class="mb-3">
  <label class="form-label">Nama</label>
  <input class="form-control" type="text" name="nama"
  value='<?php echo $nama;?>' required>
</div>

<div class="d-grid gap-2">
  <button class="btn btn-success d-block" type="submit">Daftar</button>
</div>
</form>

<?php include('inc_footer.php'); ?>