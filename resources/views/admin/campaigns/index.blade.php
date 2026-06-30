<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AdCampaign</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f8fb; overflow-x: hidden; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        #sidebar { width: 250px; background-color: #2a3042; position: fixed; top: 0; left: 0; height: 100vh; color: #a6b0cf; z-index: 1000; }
        .sidebar-brand { height: 70px; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; color: white; border-bottom: 1px solid #32394e; }
        .sidebar-menu { padding: 20px 0; list-style: none; margin: 0; }
        .sidebar-menu li a { color: #a6b0cf; text-decoration: none; display: block; padding: 12px 25px; font-size: 14.5px; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { color: #fff; background-color: #333a54; border-left: 3px solid #556ee6; }
        .menu-title { padding: 12px 25px; font-size: 11px; text-transform: uppercase; color: #6a7187; font-weight: bold; letter-spacing: 1px; }
        #main-content { margin-left: 250px; min-height: 100vh; display: flex; flex-direction: column; }
        #topbar { height: 70px; background: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 25px; box-shadow: 0 1px 5px rgba(0,0,0,0.05); }
        .content-page { padding: 25px; flex: 1; }
        .footer { background: #fff; padding: 20px 25px; text-align: left; color: #74788d; font-size: 13px; border-top: 1px solid #eff2f7; }
    </style>
</head>
<body>
    <div id="sidebar">
        <div class="sidebar-brand">
            <span><i class="fa-solid fa-bolt me-2"></i> Selamat Datang Admin</span>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-title">Menu</li>
            <li>
                <a href="{{ route('home') }}"><i class="fa-solid fa-house me-2"></i> Home (Lihat Web)</a>
            </li>
            <li class="active">
                <a href="{{ route('admin.campaigns.index') }}"><i class="fa-solid fa-database me-2"></i> Data Campaign</a>
            </li>
        </ul>
    </div>

    <div id="main-content">
        <div id="topbar">
            <div>
                <input type="text" class="form-control form-control-sm rounded-pill bg-light border-0 px-3" placeholder="Search..." style="width: 200px;">
            </div>
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=Admin&background=556ee6&color=fff" alt="User" class="rounded-circle me-3" width="32" height="32">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-power-off me-1"></i> Logout</button>
                </form>
            </div>
        </div>

        <div class="content-page">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-bold text-dark" style="letter-spacing: 0.5px;">DASHBOARD</h5>
                <small class="text-muted">Home / Data Campaign</small>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h6 class="card-title fw-bold mb-3 text-dark">Data Campaign Iklan</h6>

                    <div class="mb-4">
                        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm px-3 mb-2">
                            <i class="fa-solid fa-plus me-1"></i> Add Data
                        </a>
                        <br>
                        <button class="btn btn-secondary btn-sm px-3 me-1">Excel</button>
                        <a href="{{ route('admin.campaigns.pdf') }}" class="btn btn-secondary btn-sm px-3">PDF</a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success py-2">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table id="dataTable" class="table table-hover align-middle" style="font-size: 14px;">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>No</th>
                                    <th>ID Campaign</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Platform</th>
                                    <th>Durasi</th>
                                    <th>Biaya</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($campaigns as $index => $c)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $c->id_campaign }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $c->gambar) }}" class="rounded shadow-sm" width="55" height="55" style="object-fit: cover;" alt="{{ $c->nama_produk }}">
                                        </td>
                                        <td class="fw-medium">{{ $c->nama_produk }}</td>
                                        <td>{{ $c->platform }}</td>
                                        <td>{{ $c->durasi }}</td>
                                        <td class="text-success fw-bold">Rp {{ number_format($c->biaya, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('admin.campaigns.edit', $c->id_campaign) }}" class="btn btn-success btn-sm px-3">Edit</a>

                                            <form action="{{ route('admin.campaigns.destroy', $c->id_campaign) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus campaign ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm px-3">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer d-flex justify-content-between">
            <span>2026 &copy; Prodi Sistem Informasi.</span>
            <span>Universitas Pamulang</span>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
</body>
</html>