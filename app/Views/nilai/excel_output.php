<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Lengkap_" . str_replace(' ', '_', $matkul) . ".xls");

// MAPPING OTOMATIS: Nama Pertemuan -> ID Database
// Ini memastikan sistem tahu bahwa "Pertemuan 1" memiliki ID berapapun di DB
$mapPertemuan = [];
if (isset($list_pertemuan)) {
    foreach($list_pertemuan as $p) {
        // Simpan dengan format: $mapPertemuan['Pertemuan 1'] = 7 (misalnya ID-nya 7)
        $mapPertemuan[trim($p['nama_pertemuan'])] = $p['id'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Nilai Lengkap</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th, td { border: 1px solid black; padding: 5px; text-align: center; vertical-align: middle; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <h3 style="text-align: center;">REKAPITULASI NILAI PRAKTIKUM ELEKTRONIKA</h3>
    <h4 style="text-align: center;">Mata Kuliah: <?= esc($matkul) ?></h4>
    
    <table>
        <thead>
            <tr>
                <th rowspan="2" width="5%">No</th>
                <th rowspan="2" width="15%">NIM</th>
                <th rowspan="2" width="25%">Nama Mahasiswa</th>
                
                <!-- Selalu memunculkan 8 Kolom (Pertemuan 1-8) -->
                <th colspan="8" style="background-color: #d1ecf1;">Nilai Pretest (Per Pertemuan)</th>
                <th colspan="8" style="background-color: #d4edda;">Nilai Laporan (Per Pertemuan)</th>
                
                <th rowspan="2" width="7%">UTS</th>
                <th rowspan="2" width="7%">UAS</th>
            </tr>
            
            <tr>
                <!-- Header Pretest 1-8 -->
                <?php for($i=1; $i<=8; $i++): ?>
                    <th style="background-color: #e2e6ea;">Pert. <?= $i ?></th>
                <?php endfor; ?>

                <!-- Header Laporan 1-8 -->
                <?php for($i=1; $i<=8; $i++): ?>
                    <th style="background-color: #e2e6ea;">Pert. <?= $i ?></th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($rekap as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nim'] ?></td>
                <td class="text-left"><?= $row['nama'] ?></td>

                <!-- LOOPING NILAI PRETEST (1 sampai 8) -->
                <?php for($i=1; $i<=8; $i++): ?>
                    <?php 
                        $namaTarget = "Pertemuan $i";
                        $idPertemuan = isset($mapPertemuan[$namaTarget]) ? $mapPertemuan[$namaTarget] : null;
                        $nilai = ($idPertemuan && isset($row['detail'][$idPertemuan])) ? $row['detail'][$idPertemuan]['pretest'] : 0;
                    ?>
                    <td><?= $nilai ?></td>
                <?php endfor; ?>

                <!-- LOOPING NILAI LAPORAN (1 sampai 8) -->
                <?php for($i=1; $i<=8; $i++): ?>
                    <?php 
                        $namaTarget = "Pertemuan $i";
                        $idPertemuan = isset($mapPertemuan[$namaTarget]) ? $mapPertemuan[$namaTarget] : null;
                        $nilai = ($idPertemuan && isset($row['detail'][$idPertemuan])) ? $row['detail'][$idPertemuan]['laporan'] : 0;
                    ?>
                    <td><?= $nilai ?></td>
                <?php endfor; ?>

                <td><?= $row['uts'] ?></td>
                <td><?= $row['uas'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <br>
    <p>Dicetak pada: <?= date('d-m-Y H:i:s') ?></p>
</body>
</html>