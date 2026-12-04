<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Perangkat Baru - SIP-Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Tambah Aset Perangkat Laboratorium</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('asets.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nama Perangkat</label>
                                <input type="text" name="nama_perangkat" class="form-control" placeholder="Contoh: Laptop Dell Precision 3581" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kode Aset / Barcode</label>
                                    <input type="text" name="kode_aset" class="form-control" placeholder="Contoh: LAB-PC-842" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select" required>
                                        <option value="" disabled selected>Pilih Kategori Perangkat</option>
                                        <option value="Laptop & PC">Laptop & PC</option>
                                        <option value="Jaringan & Server">Jaringan & Server</option>
                                        <option value="Multimedia & Display">Multimedia & Display</option>
                                        <option value="Fasilitas Lab">Fasilitas Lab</option>
                                        <option value="Meubeler">Meubeler</option>
                                        <option value="Perlengkapan Kantor">Perlengkapan Kantor</option>
                                        <option value="IoT & Mikrokontroler">IoT & Mikrokontroler</option>
                                        <option value="Kabel & Adaptor">Kabel & Adaptor</option>
                                        <option value="Kamera & Lensa">Kamera & Lensa</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Spesifikasi Detail Hardware</label>
                                <textarea name="spesifikasi" class="form-control" rows="2" placeholder="Contoh: Core i7 13th Gen, 32GB RAM, NVIDIA RTX A1000"></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Lokasi Penempatan (Lab & Rak)</label>
                                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab Komputasi Lanjut - Rak B-02">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Durasi Maksimal (Hari)</label>
                                    <input type="number" name="durasi_maksimal" class="form-control" value="3" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kondisi Fisik</label>
                                    <select name="kondisi" class="form-select">
                                        <option value="Baik">Baik</option>
                                        <option value="Cukup">Cukup</option>
                                        <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status Ketersediaan</label>
                                    <select name="status" class="form-select">
                                        <option value="Tersedia">Tersedia</option>
                                        <option value="Dipinjam">Dipinjam</option>
                                        <option value="Pemeliharaan">Pemeliharaan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('asets.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan Perangkat</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>