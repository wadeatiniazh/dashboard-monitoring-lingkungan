<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Mengambil jumlah tiap jenis sampah
$organik = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM data_monitoring WHERE jenis_sampah='Organik'"))['total'];
$anorganik = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM data_monitoring WHERE jenis_sampah='Anorganik'"))['total'];
$plastik = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM data_monitoring WHERE jenis_sampah='Plastik'"))['total'];
$kertas = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM data_monitoring WHERE jenis_sampah='Kertas'"))['total'];
$logam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM data_monitoring WHERE jenis_sampah='Logam'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Grafik Monitoring Sampah</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    background:#eef3f8;
}
.card{
    margin-top:40px;
    border-radius:15px;
}
</style>

</head>
<body>

<div class="container">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Grafik Monitoring Sampah</h4>

</div>

<div class="card-body">

<canvas id="grafik" height="100"></canvas>

<br>

<a href="index.php" class="btn btn-secondary">
← Kembali ke Dashboard
</a>

</div>

</div>

</div>

<script>

const ctx=document.getElementById('grafik');

new Chart(ctx,{
type:'bar',

data:{
labels:['Organik','Anorganik','Plastik','Kertas','Logam'],
datasets:[{
label:'Jumlah Data',
data:[
<?= $organik ?>,
<?= $anorganik ?>,
<?= $plastik ?>,
<?= $kertas ?>,
<?= $logam ?>
],
backgroundColor:[
'#28a745',
'#dc3545',
'#ffc107',
'#17a2b8',
'#6f42c1'
]
}]
},

options:{
responsive:true,
plugins:{
legend:{
display:false
}
},
scales:{
y:{
beginAtZero:true
}
}
}

});

</script>

</body>
</html>