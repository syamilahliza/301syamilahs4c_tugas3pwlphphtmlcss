<?php

// ─── CARD 1: BIODATA
$nama  = "";
$npm   = "";
$kelas = "";
$sudah_isi = false;

// ─── CARD 2: KONSTANTA
$kota_domisili = "Jakarta";
$tahun_lahir   = 2005;
$sudah_isi_konstanta = true; 

// ─── CARD 3: BMI
$berat_badan  = 65;
$tinggi_cm    = 170;
$sudah_isi_bmi = true; 

// ─── HANDLE POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Card 1 ---
    if (isset($_POST["hapus"])) {
        $nama = $npm = $kelas = "";
        $sudah_isi = false;
    } elseif (isset($_POST["simpan"])) {
        $nama  = htmlspecialchars(trim($_POST["nama"]));
        $npm   = htmlspecialchars(trim($_POST["npm"]));
        $kelas = htmlspecialchars(trim($_POST["kelas"]));
        $sudah_isi = ($nama != "" || $npm != "" || $kelas != "");
    }

    // --- Card 2 ---
    if (isset($_POST["hapus_konstanta"])) {
        $kota_domisili = "";
        $tahun_lahir   = "";
        $sudah_isi_konstanta = false;
    } elseif (isset($_POST["simpan_konstanta"])) {
        $kota_domisili = htmlspecialchars(trim($_POST["kota_domisili"]));
        $tahun_lahir   = (int)$_POST["tahun_lahir"];
        $sudah_isi_konstanta = ($kota_domisili != "" || $tahun_lahir != "");
    }

    // --- Card 3 ---
    if (isset($_POST["hapus_bmi"])) {
        $berat_badan  = "";
        $tinggi_cm    = "";
        $sudah_isi_bmi = false;
    } elseif (isset($_POST["simpan_bmi"])) {
        $berat_badan = (float)$_POST["berat_badan"];
        $tinggi_cm   = (float)$_POST["tinggi_cm"];
        $sudah_isi_bmi = ($berat_badan != "" || $tinggi_cm != "");
    }

    // Pertahankan nilai card lain saat salah satu card di-POST
    if (!isset($_POST["simpan"]) && !isset($_POST["hapus"])) {
        $nama  = htmlspecialchars(trim($_POST["nama_hidden"] ?? ""));
        $npm   = htmlspecialchars(trim($_POST["npm_hidden"] ?? ""));
        $kelas = htmlspecialchars(trim($_POST["kelas_hidden"] ?? ""));
        $sudah_isi = ($nama != "" || $npm != "" || $kelas != "");
    }
    if (!isset($_POST["simpan_konstanta"]) && !isset($_POST["hapus_konstanta"])) {
        if ($_POST["kota_hidden"] ?? "" || $_POST["tahun_hidden"] ?? "") {
            $kota_domisili = htmlspecialchars(trim($_POST["kota_hidden"] ?? $kota_domisili));
            $tahun_lahir   = $_POST["tahun_hidden"] ?? $tahun_lahir;
            $sudah_isi_konstanta = ($kota_domisili != "" || $tahun_lahir != "");
        }
    }
    if (!isset($_POST["simpan_bmi"]) && !isset($_POST["hapus_bmi"])) {
        if (isset($_POST["berat_hidden"]) || isset($_POST["tinggi_hidden"])) {
            $berat_badan  = (float)($_POST["berat_hidden"] ?? $berat_badan);
            $tinggi_cm    = (float)($_POST["tinggi_hidden"] ?? $tinggi_cm);
            $sudah_isi_bmi = ($berat_badan != "" || $tinggi_cm != "");
        }
    }
}

// ─── HITUNG BMI 
if ($sudah_isi_bmi && $tinggi_cm > 0 && $berat_badan > 0) {
    $tinggi_meter = $tinggi_cm / 100;
    $bmi          = $berat_badan / ($tinggi_meter * $tinggi_meter);
    $bmi_bulat    = round($bmi, 2);
    if ($bmi < 18.5)      { $kategori = "Kurus";   $warna = "#3b82f6"; }
    elseif ($bmi < 25.0)  { $kategori = "Normal";  $warna = "#22c55e"; }
    elseif ($bmi < 30.0)  { $kategori = "Gemuk";   $warna = "#f59e0b"; }
    else                  { $kategori = "Obesitas"; $warna = "#ef4444"; }
} else {
    $tinggi_meter = 0;
    $bmi_bulat    = "-";
    $kategori     = "-";
    $warna        = "#94a3b8";
}

// ─── HITUNG USIA
$usia = ($tahun_lahir != "") ? ((int)date("Y") - (int)$tahun_lahir) : "-";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tugas Pertemuan 3 Pemrograman Web Lanjut</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f1f5f9;
      min-height: 100vh;
      padding: 30px 16px;
      color: #1e293b;
    }
    .wrap { max-width: 520px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }
    .header {
      background: #1e40af; color: white; text-align: center;
      padding: 18px; border-radius: 12px;
      font-size: 1.1rem; font-weight: 700;
    }
    .card {
      background: white; border-radius: 12px;
      padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }
    .card-title {
      font-size: 0.72rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: 1px;
      color: #64748b; margin-bottom: 14px;
    }
    .info-table { width: 100%; border-collapse: collapse; }
    .info-table td {
      padding: 8px 4px; font-size: 0.92rem;
      border-bottom: 1px solid #f1f5f9;
    }
    .info-table td:first-child { color: #64748b; width: 130px; }
    .info-table td:last-child  { font-weight: 600; }
    .info-table tr:last-child td { border-bottom: none; }
    .form-group { margin-bottom: 12px; }
    .form-group label {
      display: block; font-size: 0.8rem;
      font-weight: 600; color: #475569; margin-bottom: 5px;
    }
    .form-group input {
      width: 100%; padding: 9px 12px;
      border: 1.5px solid #e2e8f0; border-radius: 8px;
      font-size: 0.92rem; font-family: inherit;
      color: #1e293b; outline: none; transition: border-color 0.2s;
    }
    .form-group input:focus { border-color: #1e40af; }
    .btn-row { display: flex; gap: 10px; margin-top: 4px; }
    .btn {
      flex: 1; padding: 9px; border: none; border-radius: 8px;
      font-size: 0.9rem; font-weight: 600;
      cursor: pointer; transition: opacity 0.15s;
    }
    .btn:hover { opacity: 0.85; }
    .btn-simpan { background: #1e40af; color: white; }
    .btn-hapus  { background: #fee2e2; color: #b91c1c; }
    .biodata-box {
      background: #f8fafc; border: 1.5px solid #e2e8f0;
      border-radius: 10px; padding: 14px 16px; margin-bottom: 14px;
    }
    .biodata-box p { font-size: 0.9rem; margin-bottom: 6px; color: #334155; }
    .biodata-box p:last-child { margin-bottom: 0; }
    .biodata-box span { font-weight: 700; color: #1e293b; }
    .bmi-score { font-size: 2.8rem; font-weight: 800; line-height: 1; }
    .bmi-badge {
      display: inline-block; margin-top: 6px;
      padding: 3px 14px; border-radius: 20px;
      font-size: 0.82rem; font-weight: 700;
      color: white;
    }
    .bmi-detail { margin-top: 12px; font-size: 0.85rem; color: #64748b; line-height: 1.7; }
    .footer { text-align: center; font-size: 0.8rem; color: #94a3b8; padding: 4px 0 8px; }
    .divider { border: none; border-top: 1px solid #f1f5f9; margin: 14px 0; }
  </style>
</head>
<body>
<div class="wrap">

  <div class="header">Tugas Pertemuan 3 Pemrograman Web Lanjut</div>

  <!-- CARD 1: BIODATA -->
  <div class="card">
    <div class="card-title">1 — Biodata Diri</div>

    <?php if ($sudah_isi): ?>
      <div class="biodata-box">
        <p>Nama &nbsp;: <span><?php echo $nama; ?></span></p>
        <p>NPM &nbsp;&nbsp;: <span><?php echo $npm; ?></span></p>
        <p>Kelas &nbsp;: <span><?php echo $kelas; ?></span></p>
      </div>
      <form method="POST">
        <!-- Pertahankan nilai card lain -->
        <input type="hidden" name="kota_hidden"  value="<?php echo htmlspecialchars($kota_domisili); ?>">
        <input type="hidden" name="tahun_hidden" value="<?php echo htmlspecialchars($tahun_lahir); ?>">
        <input type="hidden" name="berat_hidden" value="<?php echo $berat_badan; ?>">
        <input type="hidden" name="tinggi_hidden" value="<?php echo $tinggi_cm; ?>">
        <div class="btn-row">
          <button type="submit" name="hapus" class="btn btn-hapus">Hapus &amp; Isi Ulang</button>
        </div>
      </form>

    <?php else: ?>
      <form method="POST">
        <!-- Pertahankan nilai card lain -->
        <input type="hidden" name="kota_hidden"  value="<?php echo htmlspecialchars($kota_domisili); ?>">
        <input type="hidden" name="tahun_hidden" value="<?php echo htmlspecialchars($tahun_lahir); ?>">
        <input type="hidden" name="berat_hidden" value="<?php echo $berat_badan; ?>">
        <input type="hidden" name="tinggi_hidden" value="<?php echo $tinggi_cm; ?>">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" placeholder="Contoh: Maudy Ayunda" required>
        </div>
        <div class="form-group">
          <label>NPM</label>
          <input type="text" name="npm" placeholder="Contoh: 2024001234" required>
        </div>
        <div class="form-group">
          <label>Kelas</label>
          <input type="text" name="kelas" placeholder="Contoh: S4C" required>
        </div>
        <div class="btn-row">
          <button type="submit" name="simpan" class="btn btn-simpan">Simpan Biodata</button>
        </div>
      </form>
    <?php endif; ?>
  </div>

  <!--  CARD 2: KONSTANTA -->
  <div class="card">
    <div class="card-title">2 — Konstanta</div>

    <?php if ($sudah_isi_konstanta): ?>
      <table class="info-table">
        <tr><td>Kota Domisili</td><td><?php echo htmlspecialchars($kota_domisili); ?></td></tr>
        <tr><td>Tahun Lahir</td><td><?php echo $tahun_lahir; ?></td></tr>
        <tr><td>Usia</td><td><?php echo $usia; ?> tahun</td></tr>
      </table>
      <hr class="divider">
      <form method="POST">
        <!-- Pertahankan nilai card lain -->
        <input type="hidden" name="nama_hidden"  value="<?php echo $nama; ?>">
        <input type="hidden" name="npm_hidden"   value="<?php echo $npm; ?>">
        <input type="hidden" name="kelas_hidden" value="<?php echo $kelas; ?>">
        <input type="hidden" name="berat_hidden" value="<?php echo $berat_badan; ?>">
        <input type="hidden" name="tinggi_hidden" value="<?php echo $tinggi_cm; ?>">
        <div class="btn-row">
          <button type="submit" name="hapus_konstanta" class="btn btn-hapus">Hapus &amp; Isi Ulang</button>
        </div>
      </form>

    <?php else: ?>
      <form method="POST">
        <!-- Pertahankan nilai card lain -->
        <input type="hidden" name="nama_hidden"  value="<?php echo $nama; ?>">
        <input type="hidden" name="npm_hidden"   value="<?php echo $npm; ?>">
        <input type="hidden" name="kelas_hidden" value="<?php echo $kelas; ?>">
        <input type="hidden" name="berat_hidden" value="<?php echo $berat_badan; ?>">
        <input type="hidden" name="tinggi_hidden" value="<?php echo $tinggi_cm; ?>">
        <div class="form-group">
          <label>Kota Domisili</label>
          <input type="text" name="kota_domisili" placeholder="Contoh: Jakarta" required>
        </div>
        <div class="form-group">
          <label>Tahun Lahir</label>
          <input type="number" name="tahun_lahir" placeholder="Contoh: 2005" min="1900" max="<?php echo date('Y'); ?>" required>
        </div>
        <div class="btn-row">
          <button type="submit" name="simpan_konstanta" class="btn btn-simpan">Simpan Konstanta</button>
        </div>
      </form>
    <?php endif; ?>
  </div>

  <!--  CARD 3: BMI -->
  <div class="card">
    <div class="card-title">3 — Hitung BMI</div>

    <?php if ($sudah_isi_bmi): ?>
      <table class="info-table">
        <tr><td>Berat Badan</td><td><?php echo $berat_badan; ?> kg</td></tr>
        <tr><td>Tinggi Badan</td><td><?php echo $tinggi_cm; ?> cm</td></tr>
        <?php if ($tinggi_meter > 0): ?>
        <tr><td>Rumus</td><td><?php echo $berat_badan; ?> / (<?php echo $tinggi_meter; ?>)²</td></tr>
        <?php endif; ?>
      </table>
      <div style="margin-top:16px; text-align:center;">
        <div class="bmi-score" style="color:<?php echo $warna; ?>"><?php echo $bmi_bulat; ?></div>
        <div style="font-size:0.8rem;color:#94a3b8;margin-top:2px;">kg/m²</div>
        <div class="bmi-badge" style="background:<?php echo $warna; ?>"><?php echo $kategori; ?></div>
        <div class="bmi-detail">
          Kurus &lt;18.5 &nbsp;|&nbsp; Normal 18.5–24.9 &nbsp;|&nbsp; Gemuk 25–29.9 &nbsp;|&nbsp; Obesitas &ge;30
        </div>
      </div>
      <hr class="divider">
      <form method="POST">
        <!-- Pertahankan nilai card lain -->
        <input type="hidden" name="nama_hidden"  value="<?php echo $nama; ?>">
        <input type="hidden" name="npm_hidden"   value="<?php echo $npm; ?>">
        <input type="hidden" name="kelas_hidden" value="<?php echo $kelas; ?>">
        <input type="hidden" name="kota_hidden"  value="<?php echo htmlspecialchars($kota_domisili); ?>">
        <input type="hidden" name="tahun_hidden" value="<?php echo $tahun_lahir; ?>">
        <div class="btn-row">
          <button type="submit" name="hapus_bmi" class="btn btn-hapus">Hapus &amp; Isi Ulang</button>
        </div>
      </form>

    <?php else: ?>
      <form method="POST">
        <!-- Pertahankan nilai card lain -->
        <input type="hidden" name="nama_hidden"  value="<?php echo $nama; ?>">
        <input type="hidden" name="npm_hidden"   value="<?php echo $npm; ?>">
        <input type="hidden" name="kelas_hidden" value="<?php echo $kelas; ?>">
        <input type="hidden" name="kota_hidden"  value="<?php echo htmlspecialchars($kota_domisili); ?>">
        <input type="hidden" name="tahun_hidden" value="<?php echo $tahun_lahir; ?>">
        <div class="form-group">
          <label>Berat Badan (kg)</label>
          <input type="number" name="berat_badan" placeholder="Contoh: 65" min="1" step="0.1" required>
        </div>
        <div class="form-group">
          <label>Tinggi Badan (cm)</label>
          <input type="number" name="tinggi_cm" placeholder="Contoh: 170" min="1" step="0.1" required>
        </div>
        <div class="btn-row">
          <button type="submit" name="simpan_bmi" class="btn btn-simpan">Hitung BMI</button>
        </div>
      </form>
    <?php endif; ?>
  </div>

  <div class="footer">202433500301 | Syamilah Aprilliza | S4C | Pemrograman Web Lanjut | 2026</div>

</div>
</body>
</html>