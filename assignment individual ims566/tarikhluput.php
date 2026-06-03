<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expiry Tracker | KING'S FIFO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include('navbar.php'); ?>
    
    <div class="container py-4">
        <div class="card border-0 shadow-sm p-4 text-white bg-dark">
            <h4 class="fw-bold">Expiry Tracker System (FIFO)</h4>
            <p class="small mb-0">The products listed below must be dispatched first in accordance with FIFO principles.</p>
        </div>
        
        <div class="card border-0 shadow-sm p-4 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr class="small text-muted text-uppercase">
                            <th>Batch ID</th>
                            <th>Product Name</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-danger">
                            <td>B-501</td>
                            <td class="fw-semibold">Fresh Milk 1L</td>
                            <td>05/05/2026</td>
                            <td><span class="badge bg-danger text-white uppercase">Critical</span></td>
                        </tr>
                        <tr class="table-warning">
                            <td>B-402</td>
                            <td class="fw-semibold">White Bread</td>
                            <td>12/05/2026</td>
                            <td><span class="badge bg-warning text-dark">Warning</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>