<?php
// pastikan path autoload.php sesuai dengan lokasi vendor
require __DIR__ . '/../vendor/autoload.php'; 
require __DIR__ . '/../config/config.php';  

use Dompdf\Dompdf;

// Ambil tanggal dari parameter GET, default hari ini
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// ---- AUTO-DETEKSI tabel user ----
$usersTable = null;

// coba nama umum 'users' atau 'user'
$try = ['users','user'];
foreach ($try as $t) {
    $res = $conn->query("SHOW TABLES LIKE '".$conn->real_escape_string($t)."'");
    if ($res && $res->num_rows > 0) { $usersTable = $t; break; }
}

// kalau belum ditemukan, cari tabel yang mengandung kata 'user' atau 'pegawai'
if (!$usersTable) {
    $res = $conn->query("SHOW TABLES");
    if ($res) {
        while ($r = $res->fetch_row()) {
            $t = $r[0];
            if (stripos($t, 'user') !== false || stripos($t, 'pegawai') !== false) {
                $usersTable = $t;
                break;
            }
        }
    }
}

// Ambil list kolom dari tabel user (jika ada)
$userCols = [];
if ($usersTable) {
    $colRes = $conn->query("SHOW COLUMNS FROM `".$conn->real_escape_string($usersTable)."`");
    if ($colRes) {
        while ($c = $colRes->fetch_assoc()) $userCols[] = $c['Field'];
    }
}

// kandidat nama kolom untuk NIP & NAMA (urut prioritas)
$nipCandidates = ['nip','nik','no_nip','no_pegawai','employee_id','nip_karyawan','nip_pegawai'];
$nameCandidates = ['nama','name','full_name','fullname','username','nama_lengkap','nama_user','nama_pegawai'];

$nipCol = null; foreach ($nipCandidates as $c) if (in_array($c, $userCols)) { $nipCol = $c; break; }
$nameCol = null; foreach ($nameCandidates as $c) if (in_array($c, $userCols)) { $nameCol = $c; break; }

// Susun SELECT dinamis (agar tidak memanggil kolom yang tidak ada)
$selectParts = [];
if ($nipCol) {
    $selectParts[] = "u.`".$conn->real_escape_string($nipCol)."` AS nip";
} else {
    $selectParts[] = "NULL AS nip";
}

if ($nameCol) {
    $selectParts[] = "u.`".$conn->real_escape_string($nameCol)."` AS nama";
} else {
    // fallback: jika ada kolom 'id' di user, tampilkan id sebagai 'nama' agar tidak kosong
    if (in_array('id', $userCols)) $selectParts[] = "u.`id` AS nama";
    else $selectParts[] = "NULL AS nama";
}

$selectParts[] = "a.tanggal";
$selectParts[] = "a.jam_masuk";
$selectParts[] = "a.jam_pulang";
$selectParts[] = "a.lokasi";
$selectParts[] = "a.status";

// jika tabel users tidak ditemukan, jangan join (ambil hanya dari absensi_pegawai)
if ($usersTable) {
    $sql = "SELECT " . implode(', ', $selectParts) . " 
            FROM absensi_pegawai a
            LEFT JOIN `".$conn->real_escape_string($usersTable)."` u ON a.user_id = u.id
            WHERE a.tanggal = ?";
} else {
    // users table tidak ada: ambil tanpa join, nip/nama akan NULL
    $sql = "SELECT " . implode(', ', $selectParts) . " 
            FROM absensi_pegawai a
            WHERE a.tanggal = ?";
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Query error: " . $conn->error);
}

$stmt->bind_param("s", $tanggal);
$stmt->execute();
$result = $stmt->get_result();

// Siapkan HTML untuk PDF
$html = '
<h2 style="text-align:center;">Laporan Absensi - '.htmlspecialchars($tanggal).'</h2>
<table border="1" cellspacing="0" cellpadding="6" width="100%">
  <thead>
    <tr style="background:#198754; color:white; text-align:center;">
      <th>No</th>
      <th>NIP</th>
      <th>Nama</th>
      <th>Tanggal</th>
      <th>Jam Masuk</th>
      <th>Jam Pulang</th>
      <th>Lokasi</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>';

$no = 1;
while ($data = $result->fetch_assoc()) {
    $nipVal = isset($data['nip']) && $data['nip'] !== null && $data['nip'] !== '' ? $data['nip'] : '-';
    $namaVal = isset($data['nama']) && $data['nama'] !== null && $data['nama'] !== '' ? $data['nama'] : '-';
    $statusColor = (isset($data['status']) && strtolower($data['status']) === "hadir") ? "green" : "red";

    $html .= '<tr>
        <td style="text-align:center;">'.($no++).'</td>
        <td>'.htmlspecialchars($nipVal).'</td>
        <td>'.htmlspecialchars($namaVal).'</td>
        <td>'.htmlspecialchars($data['tanggal']).'</td>
        <td>'.htmlspecialchars($data['jam_masuk']).'</td>
        <td>'.htmlspecialchars($data['jam_pulang']).'</td>
        <td>'.htmlspecialchars($data['lokasi']).'</td>
        <td style="color:'.$statusColor.'; text-align:center;">'.htmlspecialchars($data['status']).'</td>
    </tr>';
}

// Kalau tidak ada data
if ($no === 1) {
    $html .= '<tr><td colspan="8" style="text-align:center;">⚠️ Data tidak ditemukan</td></tr>';
}

$html .= '</tbody></table>';

// Generate PDF pakai Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape'); // bisa "portrait"
$dompdf->render();

// Download file PDF
$dompdf->stream("Laporan_Absensi_{$tanggal}.pdf", ["Attachment" => true]);
exit;
