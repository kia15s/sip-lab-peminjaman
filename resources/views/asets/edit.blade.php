<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perangkat - SIP-Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Aset Perangkat Laboratorium</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('asets.update', $aset->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nama Perangkat</label>
                                <input type="text" name="nama_perangkat" class="form-control" value="{{ $aset->nama_perangkat }}" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kode Aset / Barcode</label>
                                    <input type="text" name="kode_aset" class="form-control" value="{{ $aset->kode_aset }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select" required>
                                        <option value="Laptop & PC" {{ $aset->kategori == 'Laptop & PC' ? 'selected' : '' }}>Laptop & PC</option>
                                        <option value="Jaringan & Server" {{ $aset->kategori == 'Jaringan & Server' ? 'selected' : '' }}>Jaringan & Server</option>
                                        <option value="Multimedia & Display" {{ $aset->kategori == 'Multimedia & Display' ? 'selected' : '' }}>Multimedia & Display</option>
                                        <option value="Fasilitas Lab" {{ $aset->kategori == 'Fasilitas Lab' ? 'selected' : '' }}>Fasilitas Lab</option>
                                        <option value="Meubeler" {{ $aset->kategori == 'Meubeler' ? 'selected' : '' }}>Meubeler</option>
                                        <option value="Perlengkapan Kantor" {{ $aset->kategori == 'Perlengkapan Kantor' ? 'selected' : '' }}>Perlengkapan Kantor</option>
                                        <option value="IoT & Mikrokontroler" {{ $aset->kategori == 'IoT & Mikrokontroler' ? 'selected' : '' }}>IoT & Mikrokontroler</option>
                                        <option value="Kabel & Adaptor" {{ $aset->kategori == 'Kabel & Adaptor' ? 'selected' : '' }}>Kabel & Adaptor</option>
                                        <option value="Kamera & Lensa" {{ $aset->kategori == 'Kamera & Lensa' ? 'selected' : '' }}>Kamera & Lensa</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Spesifikasi Detail Hardware</label>
                                <textarea name="spesifikasi" class="form-control" rows="2">{{ $aset->spesifikasi }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Lokasi Penempatan (Lab & Rak)</label>
                                    <input type="text" name="lokasi" class="form-control" value="{{ $aset->lokasi }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Durasi Maksimal (Hari)</label>
                                    <input type="number" name="durasi_maksimal" class="form-control" value="{{ $aset->durasi_maksimal }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kondisi Fisik</label>
                                    <select name="kondisi" class="form-select">
                                        <option value="Baik" {{ $aset->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option value="Cukup" {{ $aset->kondisi == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                                        <option value="Perlu Perbaikan" {{ $aset->kondisi == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status Ketersediaan</label>
                                    <select name="status" class="form-select">
                                        <option value="Tersedia" {{ $aset->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="Dipinjam" {{ $aset->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                        <option value="Pemeliharaan" {{ $aset->status == 'Pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('asets.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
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