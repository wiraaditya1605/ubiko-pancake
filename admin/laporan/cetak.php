<<<<<<< HEAD
<?php
require '../../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include '../../config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM pembelian ORDER BY id_pembelian DESC");

$html = '

<h2 style="text-align:center;">
Laporan Penjualan Ubiko Pancake
</h2>

<table border="1"
       width="100%"
       cellspacing="0"
       cellpadding="8">

<tr>

    <th>No</th>
    <th>Nama Pembeli</th>
    <th>Tanggal</th>
    <th>Total</th>

</tr>

';

$no = 1;

while($data = mysqli_fetch_array($query)){

    $html .= '

    <tr>

        <td>'.$no++.'</td>

        <td>'.$data['nama_pembeli'].'</td>

        <td>'.$data['tanggal'].'</td>

        <td>Rp '.number_format($data['total']).'</td>

    </tr>

    ';
}

$html .= '</table>';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream('laporan_penjualan.pdf');
=======
<?php
require '../../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include '../../config/koneksi.php';

$query = mysqli_query($koneksi,
"SELECT * FROM pembelian ORDER BY id_pembelian DESC");

$html = '

<h2 style="text-align:center;">
Laporan Penjualan Ubiko Pancake
</h2>

<table border="1"
       width="100%"
       cellspacing="0"
       cellpadding="8">

<tr>

    <th>No</th>
    <th>Nama Pembeli</th>
    <th>Tanggal</th>
    <th>Total</th>

</tr>

';

$no = 1;

while($data = mysqli_fetch_array($query)){

    $html .= '

    <tr>

        <td>'.$no++.'</td>

        <td>'.$data['nama_pembeli'].'</td>

        <td>'.$data['tanggal'].'</td>

        <td>Rp '.number_format($data['total']).'</td>

    </tr>

    ';
}

$html .= '</table>';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream('laporan_penjualan.pdf');
>>>>>>> 5dc037b9736205826f5cc9ac4fd402458b487c84
?>