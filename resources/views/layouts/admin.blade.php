<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        body { background-color: #f8f8fb; overflow-x: hidden; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Sidebar SKOTE Style */
        #sidebar { width: 250px; background-color: #2a3042; position: fixed; top: 0; left: 0; height: 100vh; color: #a6b0cf; z-index: 1000; }
        .sidebar-brand { height: 70px; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; color: white; }
        .sidebar-menu { padding: 20px 0; list-style: none; margin: 0; }
        .sidebar-menu li a { color: #a6b0cf; text-decoration: none; display: block; padding: 12px 25px; font-size: 14.5px; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { color: #fff; background-color: #333a54; }
        .menu-title { padding: 12px 25px; font-size: 11px; text-transform: uppercase; color: #6a7187; font-weight: bold; letter-spacing: 1px; }
        
        /* Main Content */
        #main-content { margin-left: 250px; min-height: 100vh; display: flex; flex-direction: column; }
        
        /* Topbar */
        #topbar { height: 70px; background: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 25px; box-shadow: 0 1px 5px rgba(0,0,0,0.05); }
        .content-page { padding: 25px; flex: 1; }
        .footer { background: #fff; padding: 20px 25px; text-align: left; color: #74788d; font-size: 13px; }
    </style>
</head>
<body>

    <div id="sidebar">
        <div class="sidebar-brand">
            <span><i class="me-2">⚡</i> SKOTE</span>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-title">Menu</li>
            <li><a href="#">Home</a></li>
            <li class="active"><a href="{{ route('admin.campaigns.index') }}">Data Campaign</a></li>
        </ul>
    </div>

    <div id="main-content">
        <div id="topbar">
            <div>
                <input type="text" class="form-control form-control-sm rounded-pill bg-light border-0 px-3" placeholder="Search..." style="width: 200px;">
            </div>
            <div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf 
                    <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
        </div>

        <div class="content-page">
            @yield('content')
        </div>

        <div class="footer d-flex justify-content-between">
            <span>2026 © Prodi Sistem Informasi.</span>
            <span>Universitas Pamulang</span>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            // Mengaktifkan fitur pencarian dan pagination pada tabel
            $('#dataTable').DataTable();
        });
    </script>
</body>
</html>