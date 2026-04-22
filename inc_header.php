<?php include('inc_setup.php'); ?>
<!DOCTYPE html>
<html>
<head>  
<title><?=$nama_sistem?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- imej icon di Title bar pelayar web -->
<link rel="icon" href="images/picsart.png" type="image/png" >

<!-- memanggil bootstrap framework dan library untuk icon -->
<link href="css/bootstrap.css" rel="stylesheet">
<link href="css/bootstrap-icons.min.css" rel="stylesheet">
<style> 
* { 
    font-family: <?=$jenisfont?>, Arial, Helvetica;
    font-size: <?=$saizfont?>% ;
    color: #000000;
}

 h2, h3, p, label{
    /*ubah certain text*/
    color: #fffafa !important;
}
h4, h5{
    color:  #000000 !important;
}
.wrapper {
    border-radius: 16px;
    /* Warna latar box sistem */
    background-image: url('images/wrap.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    max-width: 900px;
    overflow: hidden;
    box-shadow: 0 1px 6px #222;
    margin: auto;
}

body{
    /* Imej latar sistem */
    background-image: url('images/bg2.jpg');
    /* Warna latar sistem jika tidak gunakan imej */
    background-color: #9c9fa2;

    margin: 0;
    padding: 0;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    background-attachment: fixed;
}

/* Tambah jenis warna baru jika perlu */
.mybg-red { background-color: #ff0000 !important; }
.mybg-purple { background-color: purple !important; }
.mybg-darkpurple {background-color: darkmagenta !important;}

/* Warna semua kotak input */
input,textarea,select {
    background-color: #fffafa !important;
    border: 2px solid #767676;
    border-radius: 8px;
}
input:focus,textarea:focus {
    background-color: #f5f4f5 !important;
}

/* Warna button bila halaman aktif */
.activepage {
  background-color: #a90ec8 !important;
  color: white !important;
}




.progress {
    /* Warna untuk LATAR bar keputusan undian */
    background-color: #dedede !important;
    background-image: none;
    -webkit-print-color-adjust: exact;
    box-shadow: inset 0 0;
    -webkit-box-shadow: inset 0 0;
}
.progress-bar {
    /* Warna untuk PROGRESS bar keputusan undian */
    background-color: #137dde !important;
    background-image: none;
    -webkit-print-color-adjust: exact;
    box-shadow: inset 0 0;
    -webkit-box-shadow: inset 0 0;
}
.btn-custom{
    /*custom for button*/ 
    background-color: #ffffff !important;
    border-color: #222 !important;
}
.btn-custom:hover{
    background-color: #a90ec8 !important;
    color: #fffafa !important;
}
.btn-custom.activepage{
    background-color: #8a0ea3 !important;

}
.table-bordered-custom{
    /*custom table edit*/
    border-radius: 14px !important;
    overflow: hidden;
}

</style>
</head>
<body>
<div class="container wrapper min-vh-100 d-flex flex-column">

<header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom">

    <img src="images/logo.png" height="100" class="d-flex mb-2 me-lg-4 me-md-0 align-items-center text-decoration-none">

    <div class="d-flex flex-column align-items-center">

        <div class="mt-2 text-center">
            <h3> <?=$nama_sistem?> </h3>
        </div>

    <ul class="nav nav-pills ms-2 me-2 m-auto">
        <li class="nav-item"><a href="index.php" class="btn btn-custom me-2">Utama</a></li>
        <li class="nav-item"><a href="senarai_undian.php" class="btn btn-custom me-2">Jom Undi</a></li>
        <?php 
         if($tahap == 'admin'){ 
          echo "
          <li class='nav-item'><a class='btn btn-custom me-2' href='admin_undian_senarai.php'>Urus Undian</a></li>
          <li class='nav-item'><a class='btn btn-custom me-2' href='admin_pengguna_senarai.php'>Urus Pengguna</a></li>
          ";
         } 
         if($tahap == 'pelawat'){ 
          echo "
          <li class='nav-item'><a class='btn btn-custom me-2' href='login.php'>Log Masuk</a></li>
          <li class='nav-item'><a class='btn btn-custom me-2' href='signup.php'>Daftar</a></li>";
         }else{
          echo "
          <li class='nav-item'><a class='btn btn-custom me-2' href='logout.php'>Log Keluar</a></li>";
         } 
        ?>
        </ul>

    </div>
</header>