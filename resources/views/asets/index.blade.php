<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Aset Perangkat - SIP-Lab</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Katalog & Daftar Aset Perangkat (SIP-Lab)</h4>
                        <a href="{{ route('asets.create') }}" class="btn btn-light btn-sm fw-bold">+ Tambah Perangkat</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center" width="5%">No</th>
                                        <th>Nama Perangkat</th>
                                        <th>Kode Aset</th>
                                        <th>Kategori</th>
                                        <th>Spesifikasi & Lokasi</th>
                                        <th class="text-center">Durasi Pinjam</th>
                                        <th class="text-center">Kondisi</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center" width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($asets as $index => $aset)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td><strong>{{ $aset->nama_perangkat }}</strong></td>
                                            <td><code>{{ $aset->kode_aset }}</code></td>
                                            <td><span class="badge bg-secondary">{{ $aset->kategori }}</span></td>
                                            <td>
                                                <small class="d-block text-muted">Spec: {{ $aset->spesifikasi ?? '-' }}</small>
                                                <small class="d-block text-primary">Lokasi: {{ $aset->lokasi ?? '-' }}</small>
                                            </td>
                                            <td class="text-center">{{ $aset->durasi_maksimal }} Hari</td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ $aset->kondisi }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($aset->status == 'Tersedia')
                                                    <span class="badge bg-success">Tersedia</span>
                                                @elseif($aset->status == 'Dipinjam')
                                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                                @else
                                                    <span class="badge bg-danger">Pemeliharaan</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="{{ route('asets.edit', $aset->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                                    
                                                    <form action="{{ route('asets.destroy', $aset->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus perangkat ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                Belum ada data aset yang tersedia di sistem.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>