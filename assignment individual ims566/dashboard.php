<?php
/**
 * FIFO SYSTEM - DASHBOARD (FUNCTIONAL)
 */

$today_date = date('d M Y');
$user_role = "Warehouse Manager";

// Summary Metrics
$total_stok = 4502;
$hampir_luput_count = 28;
$keluar_hari_ini = 112;
$max_capacity = 5500;
$capacity_percent = round(($total_stok / $max_capacity) * 100);

// FIFO List Data
$fifo_items = [
    ["produk" => "Organic Milk", "tarikh" => "2026-05-15"],
    ["produk" => "Wheat Flour", "tarikh" => "2026-06-20"],
    ["produk" => "Canned Tuna", "tarikh" => "2027-12-12"],
    ["produk" => "Cooking Oil", "tarikh" => "2026-05-10"],
    ["produk" => "Fragrant Rice", "tarikh" => "2028-01-05"]
];

function get_status_label($expiry_date) {
    $today = new DateTime();
    $expiry = new DateTime($expiry_date);
    $diff = $today->diff($expiry)->format('%r%a');

    if ($diff < 0) return ["label" => "Expired", "css" => "bg-dark"];
    if ($diff <= 14) return ["label" => "Critical", "css" => "bg-danger"];
    if ($diff <= 60) return ["label" => "Moderate", "css" => "bg-warning text-dark"];
    return ["label" => "Safe", "css" => "bg-success"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIFO System - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            /* Replace the image file name below with your actual file name */
            background-image: url('warehouse.jpg'); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #333; 
            margin: 0;
            position: relative;
        }

        /* Light overlay for readability */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(244, 247, 246, 0.85); 
            z-index: -1;
        }

        .navbar { 
            background-color: rgba(26, 34, 45, 0.95) !important; 
            backdrop-filter: blur(10px);
            padding: 1rem 2rem; 
        }

        /* Glassmorphism card effect */
        .card { 
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
        }

        .stat-card { border-left: 5px solid; transition: transform 0.2s; cursor: pointer; }
        .stat-card:hover { transform: translateY(-5px); }
        .border-primary { border-left-color: #0d6efd !important; }
        .border-danger { border-left-color: #dc3545 !important; }
        .border-success { border-left-color: #198754 !important; }
        .border-warning { border-left-color: #ffc107 !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">KING'S <span class="text-info">FIFO</span></a>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
   
    
    <!-- Link to Inventory -->
    <li class="nav-item">
        <a class="nav-link" href="inventori.php">Inventory</a>
    </li>
    
    <!-- Link to Stock In -->
    <li class="nav-item">
        <a class="nav-link" href="rekodmasuk.php">Stock In</a>
    </li>
    
    <!-- Link to Stock Out -->
    <li class="nav-item">
        <a class="nav-link" href="rekodkeluar.php">Stock Out</a>
    </li>
    
    <!-- Link to Reports -->
    <li class="nav-item">
        <a class="nav-link" href="laporan.php">Reports</a>
    </li>
</ul>

<!-- Search and Logout Section -->
            <div class="d-flex align-items-center">
                <!-- Search Box -->
                <div class="me-3">
                    <input class="form-control form-control-sm bg-dark border-secondary text-white" 
                           type="search" id="dashboardSearch" placeholder="Search product..." onkeyup="searchTable()">
                </div>
                
                <!-- Logout Button -->
                <button type="button" class="btn btn-sm btn-outline-light" onclick="confirmLogout()">Log Out</button>
            </div>
            
        </div> <!-- Close collapse navbar-collapse -->
    </div> <!-- Close container-fluid -->
</nav>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0">Warehouse Summary</h2>
            <p class="text-muted">Welcome, <?php echo $user_role; ?></p>
        </div>
        <div class="bg-white px-3 py-2 rounded shadow-sm fw-bold">📅 <?php echo $today_date; ?></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-3" onclick="window.location.href='inventori.php'">
            <div class="card stat-card border-primary p-3 h-100">
                <small class="text-muted fw-bold">TOTAL STOCK</small>
                <h1 class="fw-bold mt-2"><?php echo number_format($total_stok); ?></h1>
            </div>
        </div>
        <div class="col-md-3" onclick="window.location.href='inventori.php?filter=hampir_luput'">
            <div class="card stat-card border-danger p-3 h-100">
                <small class="text-muted fw-bold text-danger">NEAR EXPIRY</small>
                <h1 class="fw-bold mt-2 text-danger"><?php echo $hampir_luput_count; ?></h1>
            </div>
        </div>
        <div class="col-md-3" onclick="window.location.href='rekodkeluar.php'">
            <div class="card stat-card border-success p-3 h-100">
                <small class="text-muted fw-bold">DISPATCHED (TODAY)</small>
                <h1 class="fw-bold mt-2"><?php echo $keluar_hari_ini; ?></h1>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card border-warning p-3 h-100">
                <small class="text-muted fw-bold">SPACE CAPACITY</small>
                <h1 class="fw-bold mt-2"><?php echo $capacity_percent; ?>%</h1>
                <div class="progress mt-2" style="height: 8px;">
                    <div class="progress-bar bg-warning" style="width: <?php echo $capacity_percent; ?>%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Stock In & Out Trends</h5>
                    <canvas id="fifoChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">FIFO Priority List</h5>
                    <div class="table-responsive">
                        <table class="table align-middle" id="fifoTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Expiry</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($fifo_items as $item): 
                                    $st = get_status_label($item['tarikh']); ?>
                                <tr>
                                    <td class="fw-semibold small"><?php echo $item['produk']; ?></td>
                                    <td class="small"><?php echo date('d/m/y', strtotime($item['tarikh'])); ?></td>
                                    <td><span class="badge <?php echo $st['css']; ?> small"><?php echo $st['label']; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button class="btn btn-light btn-sm w-100 mt-2 text-primary fw-bold" onclick="window.location.href='inventori.php'">View All Data</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Table Search Function
    function searchTable() {
        let input = document.getElementById("dashboardSearch");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("fifoTable");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName("td")[0]; // Search in 'Product' column
            if (td) {
                let txtValue = td.textContent || td.innerText;
                tr[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
            }
        }
    }

    // 2. Logout Confirmation Function
    function confirmLogout() {
        if (confirm("Are you sure you want to log out?")) {
            // Replace with your actual logout logic/file
            window.location.href = "login.php"; 
        }
    }

    // 3. Chart.js Configuration
    const ctx = document.getElementById('fifoChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            datasets: [
                { label: 'Stock In', data: [12, 19, 13, 15, 22, 10], backgroundColor: '#1a222d' },
                { label: 'Stock Out (FIFO)', data: [15, 10, 18, 12, 17, 9], backgroundColor: '#198754' }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>