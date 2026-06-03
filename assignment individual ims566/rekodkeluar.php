<?php
/**
 * FIFO SYSTEM - STOCK OUT PAGE
 * File: rekod_keluar.php
 */

// Simulated Available Stock Data (Aligned with FIFO principles)
// Typically sorted by expiration date (ORDER BY expiry_date ASC) in SQL
$stok_tersedia = [
    ["id" => "P001", "nama" => "Organic Milk", "luput" => "2026-05-15", "baki" => 450],
    ["id" => "P004", "nama" => "Cooking Oil", "luput" => "2026-05-10", "baki" => 300],
    ["id" => "P002", "nama" => "Wheat Flour", "luput" => "2026-06-20", "baki" => 1200],
];

// Simulated Recent Stock Out Logs
$log_keluar = [
    ["tarikh" => "2026-05-02", "produk" => "Canned Tuna", "qty" => 20, "tujuan" => "Retail Sales"],
    ["tarikh" => "2026-05-02", "produk" => "Fragrant Rice", "qty" => 5, "tujuan" => "Damaged/Discarded"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Out Record - KING'S FIFO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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

        /* Glassmorphism card design layout */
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
                <li class="nav-item"><a class="nav-link active" href="rekodkeluar.php">Stock Out</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php">Reports</a></li>
            </ul>
            <a href="login.php" class="btn btn-sm btn-outline-light" onclick="return confirm('Are you sure you want to log out?')">Log Out</a>
        </div>
    </div>
</nav>

<div class="container-fluid p-4">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3 text-danger">Record Stock Out</h4>
                    
                    <div class="alert alert-warning mb-4 p-2 small border-0 text-dark" style="background-color: rgba(255, 193, 7, 0.2);">
                        <strong>FIFO Info:</strong> Please select products based on the earliest expiry date.
                    </div>

                    <form id="formRekodKeluar" onsubmit="handleKeluar(event)">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Select Product (Sorted by Expiry)</label>
                            <select class="form-select" id="pilih_produk" required onchange="updateBaki()">
                                <option value="">-- Select Available Stock --</option>
                                <?php foreach($stok_tersedia as $stok): ?>
                                    <option value="<?php echo $stok['id']; ?>" data-baki="<?php echo $stok['baki']; ?>">
                                        <?php echo $stok['nama']; ?> (Expiry: <?php echo date('d/m/y', strtotime($stok['luput'])); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Current Balance</label>
                                <input type="text" class="form-control bg-light" id="baki_display" readonly value="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Quantity Out</label>
                                <input type="number" class="form-control" id="qty_keluar" min="1" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Purpose of Stock Out</label>
                            <select class="form-select" id="tujuan" required>
                                <option value="Sales">Sales / Consumption</option>
                                <option value="Damaged">Damaged Stock</option>
                                <option value="Expired">Expired Stock</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger fw-bold py-2">Confirm Stock Out</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Recent Stock Out Logs</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="small text-muted text-uppercase">
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Purpose</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($log_keluar as $log): ?>
                                <tr>
                                    <td class="small"><?php echo date('d/m/Y', strtotime($log['tarikh'])); ?></td>
                                    <td class="fw-semibold small"><?php echo $log['produk']; ?></td>
                                    <td><span class="badge bg-danger-subtle text-danger">- <?php echo $log['qty']; ?></span></td>
                                    <td class="small"><?php echo $log['tujuan']; ?></td>
                                    <td><span class="badge bg-success-subtle text-success">Recorded</span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Dynamically update the current balance view display
    function updateBaki() {
        const select = document.getElementById('pilih_produk');
        const baki = select.options[select.selectedIndex].getAttribute('data-baki');
        document.getElementById('baki_display').value = baki ? baki + " units" : "0";
    }

    // Handle stock out verification checks
    function handleKeluar(event) {
        event.preventDefault();
        
        const qtyKeluar = parseInt(document.getElementById('qty_keluar').value);
        const bakiSemasa = parseInt(document.getElementById('baki_display').value);

        if (qtyKeluar > bakiSemasa) {
            alert("Error: Stock out quantity exceeds available stock balance!");
            return;
        }

        alert("Success! Stock out has been successfully recorded in accordance with FIFO principles.");
        document.getElementById('formRekodKeluar').reset();
        document.getElementById('baki_display').value = "0";
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>