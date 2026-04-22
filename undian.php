<?php
include('inc_header.php');
semak_tahap('pengguna-admin');

if(isset($_GET['idundian'])){
    $idundian=$_GET['idundian'];
}else{
    exit("<script>alert('ID undian diperlukan.'); window.location.replace('senarai_undian.php');</script>");

}

$idpengguna= $_SESSION['idpengguna'];
$tahap= $_SESSION['tahap'];

$sql="SELECT * FROM undian WHERE idundian = '$idundian' LIMIT 1";
$result = query($db,$sql);

if(mysqli_num_rows($result)>0){
    $data=mysqli_fetch_array($result);
    $label_undian = $data['label_undian'];
    $detail= $data['detail'];
    $imej= $data['imej'];
    //Semak jika pengguna telah mengundi & abaikan semakan jika admin yang buka

    if(semak_undi($idundian,$idpengguna) && $tahap != 'admin'){
       echo "<script> alert('Respon anda ada dalam rekod.Anda telah mengundi.');
       window.location.replace('senarai_undian.php');</script>";
    }

    if(semak_tahap($data['masa_tamat'])&& $tahap != 'admin'){
        exit("<script>alert('Undian ini telah ditutup.');
        window.location.replace('senarai_undian.php');</script>");
    }
}else{
    exit("<script>alert('Undian $idundian tidak wujud.');
    window.location.replace('index.php');</script>");
}
?>
<div class='d-flex justify-content-center w-100 mb-2'>
    <div class='card'>
        <div class="card-header py-3 text-center">
            <h4><?= $label_undian ?></h4>
                <?php
                if(!empty($imej)){
                    echo "<img src='$image_folder/$imej' class='border rounded'
                    alt='Gambar Undian' width='100%'>";
                }
                echo $detail;
                ?>
        </div>
        <div class='card-body mx-1'>
<form method="POST" action="undian_proses.php">
<input type="hidden" name="undian" value="<?=$idundian?>">
<?php
$sql = "SELECT * FROM soalan WHERE idundian ='$idundian' ORDER BY idsoalan ASC";
$result1= query($db,$sql);

if(mysqli_num_rows($result1)> 0){
    while($soalan =mysqli_fetch_array($result1)){
        $idsoalan=$soalan['idsoalan'];
        $label_Soalan=$soalan['label_Soalan'];

        echo "<h5 class='mt-4'>$label_Soalan</h5>";

        $sql = "SELECT * FROM jawapan WHERE idsoalan = '$idsoalan'
            ORDER BY idjawapan ASC";
        $result2= query($db,$sql);
        
        while($jawapan= mysqli_fetch_array($result2)){
            $idjawapan=$jawapan['idjawapan'];
            $label_jawapan = $jawapan['label_jawapan'];

            echo "<div class='form-check'>
            <input type='radio' name='respon[$idsoalan]' value='$idjawapan'
                id='$idsoalan-$idjawapan' required>
            <label for='$idsoalan-$idjawapan'><span style='color:black;'>$label_jawapan</span></label>
            </div>";
        }
    }
    echo "<button class='btn btn-sm btn-success mt-4' type='submit' value='Hantar'>
          Hantar Undian</button>";
}else{
    echo "Belum ada soalan.";
}
?>
</form>
    </div>
   </div>
</div>
<?php include('inc_footer.php');?>    