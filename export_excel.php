<?php
include "koneksi.php";

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Monitoring_Lingkungan.xls");

?>

<table border="1">

<tr style="background:#005BAC;color:white;">
    <th>No</th>
    <th>Tanggal</th>
    <th>Lokasi</th>
    <th>Jenis Sampah</th>
    <th>Berat (Kg)</th>
    <th>Volume</th>
    <th>Status</th>
    <th>Keterangan</th>
</tr>

<?php

$no=1;

$data=mysqli_query($conn,"SELECT * FROM data_monitoring ORDER BY tanggal DESC");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['tanggal']; ?></td>

<td><?= $d['lokasi']; ?></td>

<td><?= $d['jenis_sampah']; ?></td>

<td><?= $d['berat']; ?></td>

<td><?= $d['volume']; ?></td>

<td><?= $d['status']; ?></td>

<td><?= $d['keterangan']; ?></td>

</tr>

<?php } ?>

</table>