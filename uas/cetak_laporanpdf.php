<?php
require('fpdf.php'); 
include 'koneksi.php';

$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(280,7,'LAPORAN DATA DOSEN MENGAJAR',0,1,'C');

$pdf->Cell(10,7,'',0,1); 

$pdf->SetFont('Arial','B',10);
$pdf->Cell(25,6,'NIP',1,0,'C');
$pdf->Cell(50,6,'Nama Dosen',1,0,'C');
$pdf->Cell(25,6,'Jenis Kelamin',1,0,'C');
$pdf->Cell(60,6,'Alamat',1,0,'C');
$pdf->Cell(35,6,'No Telepon',1,0,'C');
$pdf->Cell(85,6,'Mata Kuliah',1,0,'C');
$pdf->Ln();

$pdf->SetFont('Arial','',10);
$query = mysqli_query($conn, "SELECT Dosen.*, MataKuliah.nama_matkul 
                              FROM Dosen 
                              LEFT JOIN MataKuliah ON Dosen.kode_matkul = MataKuliah.kode");

while($data = mysqli_fetch_array($query)){
    $pdf->Cell(25,6,$data['nip'],1);
    $pdf->Cell(50,6,$data['nama'],1);
    $pdf->Cell(25,6,$data['jenis_kelamin'],1);
    $pdf->Cell(60,6,$data['alamat'] . ', ' . $data['kota'],1);
    $pdf->Cell(35,6,$data['no_telp'],1);
    $pdf->Cell(85,6,$data['nama_matkul'] ? $data['nama_matkul'] : 'Belum diatur',1);
    $pdf->Ln();
}

$pdf->Output();
?>