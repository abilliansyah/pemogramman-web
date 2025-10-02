<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Biodata & Pencarian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Form Biodata Mahasiswa</h2>
    <form method="POST" class="card p-4 shadow mb-5">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Program Studi</label>
            <select name="prodi" class="form-select">
                <option value="Informatika">Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Elektro">Teknik Elektro</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label><br>
            <input type="radio" name="jk" value="Laki-laki" required> Laki-laki
            <input type="radio" name="jk" value="Perempuan" required> Perempuan
        </div>
        <div class="mb-3">
            <label class="form-label">Hobi</label><br>
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
            <input type="checkbox" name="hobi[]" value="Musik"> Musik
            <input type="checkbox" name="hobi[]" value="Gaming"> Gaming
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" name="submit_biodata" class="btn btn-primary">Kirim</button>
    </form>

    <?php if (isset($_POST['submit_biodata'])): ?>
        <h4 class="mb-3">Data Biodata Mahasiswa</h4>
        <table class="table table-bordered table-striped">
            <tr><th>Nama Lengkap</th><td><?= htmlspecialchars($_POST['nama']) ?></td></tr>
            <tr><th>NIM</th><td><?= htmlspecialchars($_POST['nim']) ?></td></tr>
            <tr><th>Program Studi</th><td><?= htmlspecialchars($_POST['prodi']) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= htmlspecialchars($_POST['jk']) ?></td></tr>
            <tr><th>Hobi</th><td><?= isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : '-' ?></td></tr>
            <tr><th>Alamat</th><td><?= nl2br(htmlspecialchars($_POST['alamat'])) ?></td></tr>
        </table>
    <?php endif; ?>

    <hr class="my-5">

    <h2 class="text-center mb-4">Form Pencarian</h2>
    <form method="GET" class="card p-4 shadow">
        <div class="mb-3">
            <label class="form-label">Kata Kunci Pencarian</label>
            <input type="text" name="keyword" class="form-control" required>
        </div>
        <button type="submit" name="cari" class="btn btn-success">Cari</button>
    </form>

    <?php if (isset($_GET['cari'])): ?>
        <div class="alert alert-info mt-4">
            Anda mencari data dengan kata kunci: 
            <strong><?= htmlspecialchars($_GET['keyword']) ?></strong>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
