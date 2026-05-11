<?php
include "koneksi.php";

$query = $db->prepare("SELECT * FROM Pendaftaran");
$query->execute();
$data = $query->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftaran</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>

<body>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
    }

    button {
        padding: 10px 18px;
        margin: 20px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    #areaCetak {
        width: 800px;
        margin: 20px auto;
        padding: 40px;
        background: white;
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
    }

    th, td {
        border: 1px solid black;
        padding: 10px;
        text-align: left;
    }

    th {
        background: #eaeaea;
        text-align: center;
    }
</style>

<button onclick="cetakPDF()">Cetak PDF</button>

<div id="areaCetak">
    <h2>DAFTAR PESERTA PENDAFTARAN LOMBA CATUR UPJ</h2>
    <h4>UNIVERSITAS PEMBANGUNAN JAYA</h4>

    <table>
        <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>ALAMAT</th>
            <th>JENIS KELAMIN</th>
            <th>PEKERJAAN</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ($data as $row): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['Nama']; ?></td>
            <td><?php echo $row['Alamat']; ?></td>
            <td><?php echo $row['Gender']; ?></td>
            <td><?php echo $row['Pekerjaan']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<<script>
async function cetakPDF() {

    const area = document.getElementById("areaCetak");

    const canvas = await html2canvas(area, {
        scale: 2
    });

    const imgData = canvas.toDataURL("image/png");

    const { jsPDF } = window.jspdf;

    const pdf = new jsPDF("p", "mm", "a4");

    const pdfWidth = pdf.internal.pageSize.getWidth();

    const imgWidth = pdfWidth - 20;

    const imgHeight = canvas.height * imgWidth / canvas.width;

    pdf.addImage(imgData, "PNG", 10, 10, imgWidth, imgHeight);

    // langsung download
    pdf.save("data-pendaftaran.pdf");
}
</script>

</body>
</html>