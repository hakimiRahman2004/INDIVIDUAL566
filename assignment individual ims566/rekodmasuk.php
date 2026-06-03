<?php
/**
 * FIFO SYSTEM - STOCK IN PAGE
 * File: rekod_masuk.php
 */

// Simulated Data (Typically pulled from database for dropdown options)
$kategori_list = ["Dry Goods", "Beverages", "Canned Food", "Cooking Ingredients"];

// Simulated Recent Stock In Logs
$log_masuk = [
    ["tarikh" => "2026-05-02", "produk" => "Organic Milk", "qty" => 50, "penerima" => "Ali"],
    ["tarikh" => "2026-05-01", "produk" => "Granulated Sugar", "qty" => 100, "penerima" => "Siti"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock In Record - KING'S FIFO</title>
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

        /* Glassmorphism card layout */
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
                <li class="nav-item"><a class="nav-link active" href="rekodmasuk.php">Stock In</a></li>
                <li class="nav-item"><a class="nav-link" href="rekodkeluar.php">Stock Out</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php">Reports</a></li>
            </ul>
            <a href="login.php" class="btn btn-sm btn-outline-light" onclick="return confirm('Are you sure you want to log out?')">Log Out</a>
        </div>
    </div>
</nav>

<div class="container-fluid p-4">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-primary">Register Stock In</h4>
                    <form id="formRekodMasuk" onsubmit="handleSimpan(event)">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="nama_produk" placeholder="e.g. Fragrant Rice" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" id="kategori" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($kategori_list as $kat): ?>
                                        <option value="<?php echo $kat; ?>"><?php echo $kat; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Quantity (Units)</label>
                                <input type="number" class="form-control" id="qty" min="1" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" class="form-control" id="tarikh_luput" required>
                            <small class="text-muted *small">*Critically important for tracking FIFO sorting orders</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Supplier Name / Remarks</label>
                            <textarea class="form-control" rows="2" id="catatan"></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold py-2">Confirm Stock Intake</button>
                            <button type="reset" class="btn btn-light btn-sm">Clear Form</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Recent Stock In Logs</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="small text-muted text-uppercase">
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Receiver</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($log_masuk as $log): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($log['tarikh'])); ?></td>
                                    <td class="fw-semibold"><?php echo $log['produk']; ?></td>
                                    <td><span class="badge bg-info text-dark">+ <?php echo $log['qty']; ?></span></td>
                                    <td class="small"><?php echo $log['penerima']; ?></td>
                                    <td><span class="badge bg-success-subtle text-success border border-success">Success</span></td>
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
    function handleSimpan(event) {
        event.preventDefault();
        
        // Form field data retrieval (For frontend simulation)
        const produk = document.getElementById('nama_produk').value;
        const qty = document.getElementById('qty').value;

        // Feedback Simulation Confirmation Alert
        alert(`Success! ${qty} units of ${produk} have been successfully recorded into the FIFO system.`);
        
        // This is where you would introduce fetch() or AJAX to forward inputs to your backend database handler (PHP/MySQL)
        document.getElementById('formRekodMasuk').reset();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>