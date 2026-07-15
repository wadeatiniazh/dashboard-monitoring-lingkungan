<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM data_monitoring ORDER BY tanggal DESC");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Laporan Monitoring Sampah</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-dark">

<div class="container-fluid">

<span class="navbar-brand">

Laporan Monitoring Sampah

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

<i class="bi bi-file-earmark-text-fill"></i>

Laporan Monitoring Sampah

</h4>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Lokasi</th>

<th>Jenis Sampah</th>

<th>Berat (Kg)</th>

<th>Volume</th>

<th>Status</th>

<th>Keterangan</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['tanggal']; ?></td>

<td><?= $d['lokasi']; ?></td>

<td><?= $d['jenis_sampah']; ?></td>

<td><?= $d['berat']; ?></td>

<td><?= $d['volume']; ?></td>

<td>

<?php

if($d['status']=="Normal"){

echo "<span class='badge bg-success'>Normal</span>";

}elseif($d['status']=="Penuh"){

echo "<span class='badge bg-danger'>Penuh</span>";

}else{

echo "<span class='badge bg-warning text-dark'>Diangkut</span>";

}

?>

</td>

<td><?= $d['keterangan']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<br>

<button onclick="window.print()" class="btn btn-success">

<i class="bi bi-printer-fill"></i>

Cetak Laporan

</button>

<a href="index.php" class="btn btn-primary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

</div>

</div>

</body>

</html>