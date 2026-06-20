<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| FORMAT TANGGAL INDONESIA
|--------------------------------------------------------------------------
*/
$bulanIndonesia = [
    'January' => 'Januari',
    'February' => 'Februari',
    'March' => 'Maret',
    'April' => 'April',
    'May' => 'Mei',
    'June' => 'Juni',
    'July' => 'Juli',
    'August' => 'Agustus',
    'September' => 'September',
    'October' => 'Oktober',
    'November' => 'November',
    'December' => 'Desember'
];

function tanggalIndonesia($tanggal) {

    global $bulanIndonesia;

    $timestamp = strtotime($tanggal);

    $bulan = date('F', $timestamp);

    $bulan = $bulanIndonesia[$bulan];

    return date('d', $timestamp) . ' ' . $bulan . ' ' . date('Y', $timestamp);
}

$current_date = tanggalIndonesia(date('Y-m-d'));


/*
|--------------------------------------------------------------------------
| AMBIL DATA DARI FORM
|--------------------------------------------------------------------------
*/
$idPengunjung   = $_POST['idPengunjung'] ?? [];
$namaPengunjung = $_POST['namapengunjung'] ?? [];
$noPengunjung   = $_POST['nopengunjung'] ?? [];
$jenisTitipan   = $_POST['jenisTitipan'] ?? [];
$namaWbp        = $_POST['namaWbp'] ?? [];
$fotoPengunjung = $_POST['fotoPengunjung'] ?? [];
$tanggal        = $_POST['tanggal'] ?? [];


/*
|--------------------------------------------------------------------------
| MPDF
|--------------------------------------------------------------------------
*/
$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'arial',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 15,
    'margin_bottom' => 15
]);


/*
|--------------------------------------------------------------------------
| HTML PDF
|--------------------------------------------------------------------------
*/
$html = '

<style>

body{
    font-family: Arial, sans-serif;
}

table{
    width:100%;
    border-collapse: collapse;
    margin-top:15px;
}

th, td{
    border:1px solid black;
    padding:8px;
    text-align:center;
    font-size:10px;
    vertical-align: middle;
}

th{
    background:#f2f2f2;
}

.title{
    text-align:center;
}

.title h1{
    margin-bottom:0;
    font-size:22px;
}

.title h3{
    margin-top:5px;
    font-weight:normal;
    font-size:14px;
}

.signature{
    text-align:right;
    margin-bottom:15px;
    font-size:12px;
}

.note{
    margin-top:25px;
    font-size:12px;
    line-height:1.7;
    background:#f9f9f9;
    padding:15px;
    border-radius:5px;
}

.foto{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:5px;
}

</style>


<div class="signature">
    Pontianak, '.$current_date.'
</div>


<table style="border:none;">

<tr style="border:none;">

<td style="width:100px; border:none;">
    <img src="https://lpsemarang.or.id/dist/images/logo_pemasyarakatan.png" 
         style="width:90px;">
</td>

<td style="border:none;" class="title">

    <h1>Laporan Histori E-Titipan</h1>

    <h3>
        Rumah Tahanan Negara Putussibau
    </h3>

</td>

</tr>

</table>


<table>

<thead>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Foto Pengunjung</th>
    <th>Nama Penitip</th>
    <th>No HP</th>
    <th>Jenis Titipan</th>
    <th>Nama WBP</th>
</tr>

</thead>

<tbody>
';


/*
|--------------------------------------------------------------------------
| LOOP DATA
|--------------------------------------------------------------------------
*/
for($i = 0; $i < count($namaPengunjung); $i++){

    $fotoPath = "../upload/" . $fotoPengunjung[$i];

    $fotoHtml = '';

    if(file_exists($fotoPath)){

        $fotoHtml = '<img src="'.$fotoPath.'" class="foto">';

    }else{

        $fotoHtml = 'Foto Tidak Ada';
    }

    $html .= '

    <tr>

        <td>'.($i + 1).'</td>

        <td>'.tanggalIndonesia($tanggal[$i]).'</td>

        <td>'.$fotoHtml.'</td>

        <td>'.$namaPengunjung[$i].'</td>

        <td>'.$noPengunjung[$i].'</td>

        <td>'.$jenisTitipan[$i].'</td>

        <td>'.$namaWbp[$i].'</td>

    </tr>

    ';
}


/*
|--------------------------------------------------------------------------
| PENUTUP
|--------------------------------------------------------------------------
*/
$html .= '

</tbody>

</table>


<div class="note">

    <h4>Catatan:</h4>

    <p>
        Laporan ini merupakan hasil data histori penitipan barang 
        pada sistem E-Titipan Rumah Tahanan Negara Putussibau.
    </p>

    <p>
        Data yang tercetak mengikuti filter yang sedang aktif 
        pada halaman dashboard admin.
    </p>

    <p>
        Dokumen ini dibuat secara otomatis oleh sistem 
        RUSSIBA E-Titipan.
    </p>

</div>

';


/*
|--------------------------------------------------------------------------
| GENERATE PDF
|--------------------------------------------------------------------------
*/
$mpdf->WriteHTML($html);

$mpdf->Output('Laporan_Histori_E_Titipan.pdf', 'I');

?>