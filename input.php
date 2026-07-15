<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];


    // KOORDINAT LOKASI
    if($lokasi=="PLN Indonesia Power UBP Keramasan"){

        $latitude=-3.0311938405841907;
        $longitude=104.74477016137783;

    }

    elseif($lokasi=="PLN ULP Indralaya"){

        $latitude=-3.210879896132725;
        $longitude=104.63948134603334;

    }

    elseif($lokasi=="PT PLN PLTD Sungai Juaro"){

        $latitude=-2.96788006424482;
        $longitude=104.80983885705028;

    }

    elseif($lokasi=="PLN Talang Duku PLTG"){

        $latitude=-1.520010973977414;
        $longitude=103.6652269288361;

    }

    elseif($lokasi=="ULTG Borang"){

        $latitude=-2.926754475696542;
        $longitude=104.64559082083449;

    }


    $jenis = $_POST['jenis'];
    $berat = $_POST['berat'];
    $volume = $_POST['volume'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];


    $query = mysqli_query($conn,"INSERT INTO data_monitoring
    (tanggal,lokasi,jenis_sampah,berat,volume,status,keterangan)
    VALUES
    ('$tanggal','$lokasi','$jenis','$berat','$volume','$status','$keterangan')");


    if($query){

        echo "<script>
        alert('Data berhasil disimpan!');
        window.location='index.php';
        </script>";

    }else{

        echo "<script>
        alert('Data gagal disimpan!');
        </script>";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Input Data Monitoring Sampah</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container-fluid">

<span class="navbar-brand">

Dashboard Monitoring Lingkungan

</span>

</div>

</nav>

<div class="sidebar">

<h5 class="text-center mt-4 mb-4">

MENU

</h5>

<a href="index.php">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="input.php">

<i class="bi bi-plus-circle-fill"></i>

Input Data

</a>

<a href="laporan.php">

<i class="bi bi-file-earmark-text-fill"></i>

Laporan

</a>

</div>

<div class="content">

<div class="card">

<div class="card-header bg-primary text-white">

<h4>

<i class="bi bi-pencil-square"></i>

Input Data Monitoring Sampah

</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="row">

<div class="col-md-6">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="col-md-6">

<label>Lokasi TPS</label>

<select name="lokasi" class="form-select" required>

<option value="">-- Pilih Lokasi --</option>

<option value="PLN Indonesia Power UBP Keramasan">
PLN Indonesia Power UBP Keramasan
</option>

<option value="PLN ULP Indralaya">
PLN ULP Indralaya
</option>

<option value="PT PLN PLTD Sungai Juaro">
PT PLN PLTD Sungai Juaro
</option>

<option value="PLN Talang Duku PLTG">
PLN Talang Duku PLTG
</option>

<option value="ULTG Borang">
ULTG Borang
</option>

</select>

</div>

</div>

<br>

<div class="row">

<div class="col-md-6">

<label>Jenis Sampah</label>

<select
name="jenis"
class="form-select">

<option>Organik</option>

<option>Anorganik</option>

<option>Plastik</option>

<option>Kertas</option>

<option>Logam</option>

<option>Kaca</option>

</select>

</div>

<div class="col-md-6">

<label>Status</label>

<select
name="status"
class="form-select">

<option>Normal</option>

<option>Penuh</option>

<option>Diangkut</option>

</select>

</div>

</div>

<br>

<div class="row">

<div class="col-md-6">

<label>Berat (Kg)</label>

<input
type="number"
step="0.01"
name="berat"
class="form-control"
required>

</div>

<div class="col-md-6">

<label>Volume (%)</label>

<input
type="number"
step="0.01"
name="volume"
class="form-control"
required>

</div>

</div>

<br>

<label>Keterangan</label>

<textarea
name="keterangan"
class="form-control"
rows="4"></textarea>

<br>

<button
type="submit"
name="simpan"
class="btn btn-success">

<i class="bi bi-save"></i>

Simpan Data

</button>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>