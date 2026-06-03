<?php
/**
 * FIFO SYSTEM - REPORTS PAGE
 * File: laporan.php
 */

// Simulated Monthly Report Data
$laporan_bulanan = [
    ["bulan" => "January", "masuk" => 1200, "keluar" => 1100],
    ["bulan" => "February", "masuk" => 1500, "keluar" => 1450],
    ["bulan" => "March", "masuk" => 900, "keluar" => 1000],
    ["bulan" => "April", "masuk" => 1800, "keluar" => 1600],
];

// Simulated Top Dispatched Stocks (Top Products)
$top_products = [
    ["nama" => "Organic Milk", "qty" => 850, "status" => "Fast"],
    ["nama" => "Wheat Flour", "qty" => 720, "status" => "Fast"],
    ["nama" => "Fragrant Rice", "qty" => 300, "status" => "Moderate"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annual Report - KING'S FIFO</title>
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
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="inventori.php">Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="rekodmasuk.php">Stock In</a></li>
                <li class="nav-item"><a class="nav-link" href="rekodkeluar.php">Stock Out</a></li>
                <li class="nav-item"><a class="nav-link active" href="laporan.php">Reports</a></li>
            </ul>
            <a href="login.php" class="btn btn-sm btn-outline-light" onclick="return confirm('Are you sure you want to log out?')">Log Out</a>
        </div>
    </div>
</nav>

<div class="container-fluid p-4">
    
    <div class="report-header p-4 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold m-0">Inventory Analysis Report</h3>
            <p class="m-0 opacity-75">Warehouse performance for the year 2026</p>
        </div>
        <button class="btn btn-info btn-sm fw-bold text-white" onclick="window.print()">🖨️ Print Report</button>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card h-100 p-4">
                <h5 class="fw-bold mb-4">Monthly Stock Movement (Stock In vs Stock Out)</h5>
                <canvas id="reportChart"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 mb-4 bg-primary text-white">
                <small class="opacity-75">Inventory Turnover Rate</small>
                <h2 class="fw-bold">82%</h2>
                <div class="progress mt-2" style="height: 5px; background: rgba(255,255,255,0.2);">
                    <div class="progress-bar bg-white" style="width: 82%"></div>
                </div>
            </div>

            <div class="card p-4">
                <h5 class="fw-bold mb-3">Top Selling Products</h5>
                <ul class="list-group list-group-flush">
                    <?php foreach($top_products as $prod): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <div class="fw-bold small"><?php echo $prod['nama']; ?></div>
                            <small class="text-muted"><?php echo $prod['qty']; ?> units dispatched</small>
                        </div>
                        <span class="badge <?php echo $prod['status'] == 'Fast' ? 'bg-success' : 'bg-warning text-dark'; ?> rounded-pill">
                            <?php echo $prod['status']; ?>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="col-12">
            <div class="card p-4">
                <h5 class="fw-bold mb-4">Monthly Analysis Data</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Month</th>
                                <th>Stock In (Units)</th>
                                <th>Stock Out (Units)</th>
                                <th>Ending Stock Balance</th>
                                <th>Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($laporan_bulanan as $data): 
                                $baki = $data['masuk'] - $data['keluar'];
                            ?>
                            <tr>
                                <td class="fw-bold"><?php echo $data['bulan']; ?></td>
                                <td><?php echo number_format($data['masuk']); ?></td>
                                <td><?php echo number_format($data['keluar']); ?></td>
                                <td><?php echo number_format($baki); ?></td>
                                <td>
                                    <?php if($baki > 0): ?>
                                        <span class="text-success small">▲ Surplus</span>
                                    <?php else: ?>
                                        <span class="text-danger small">▼ Deficit</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Report Chart Configuration
    const ctx = document.getElementById('reportChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr'],
            datasets: [
                {
                    label: 'Stock In',
                    data: [1200, 1500, 900, 1800],
                    borderColor: '#0dcaf0',
                    backgroundColor: 'rgba(13, 202, 240, 0.1)',
                    fill: true,
                    tension: 0.3
                },
                {
                    label: 'Stock Out',
                    data: [1100, 1450, 1000, 1600],
                    borderColor: '#198754',
                    backgroundColor: 'transparent',
                    borderDash: [5, 5],
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>