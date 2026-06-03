<?php
/**
 * FIFO SYSTEM - INVENTORY PAGE (FUNCTIONAL)
 */

// Simulated Inventory Data
$inventori = [
    ["id" => "P001", "nama" => "Organic Milk 1L", "kategori" => "Beverages", "stok" => 450, "luput" => "2026-05-15"],
    ["id" => "P002", "nama" => "Wheat Flour 1kg", "kategori" => "Dry Goods", "stok" => 1200, "luput" => "2026-06-20"],
    ["id" => "P003", "nama" => "Canned Tuna", "kategori" => "Canned Food", "stok" => 800, "luput" => "2027-12-12"],
    ["id" => "P004", "nama" => "Cooking Oil 5kg", "kategori" => "Cooking Ingredients", "stok" => 300, "luput" => "2026-05-10"],
    ["id" => "P005", "nama" => "Fragrant Rice 10kg", "kategori" => "Dry Goods", "stok" => 150, "luput" => "2028-01-05"],
];

function get_status_label($expiry_date) {
    $today = new DateTime();
    $expiry = new DateTime($expiry_date);
    $diff = $today->diff($expiry)->format('%r%a');

    if ($diff < 0) return ["label" => "Expired", "css" => "bg-dark", "key" => "expired"];
    if ($diff <= 14) return ["label" => "Critical", "css" => "bg-danger", "key" => "critical"];
    if ($diff <= 60) return ["label" => "Moderate", "css" => "bg-warning text-dark", "key" => "moderate"];
    return ["label" => "Safe", "css" => "bg-success", "key" => "safe"];
}
?>

<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Functional Inventory - KING'S FIFO</title>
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
                <li class="nav-item"><a class="nav-link active" href="inventori.php">Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="rekodmasuk.php">Stock In</a></li>
                <li class="nav-item"><a class="nav-link" href="rekodkeluar.php">Stock Out</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php">Reports</a></li>
            </ul>
            <button class="btn btn-sm btn-outline-danger" onclick="logout()">Log Out</button>
        </div>
    </div>
</nav>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Inventory List</h2>
        <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Add Stock</button>
    </div>

    <div class="card mb-4 p-3">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control" placeholder="Search product name..." onkeyup="filterTable()">
            </div>
            <div class="col-md-6">
                <select id="statusFilter" class="form-select" onchange="filterTable()">
                    <option value="">All Statuses</option>
                    <option value="critical">Critical</option>
                    <option value="moderate">Moderate</option>
                    <option value="safe">Safe</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="inventoryTable">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">ID</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventori as $item): 
                        $st = get_status_label($item['luput']); ?>
                    <tr data-status="<?php echo $st['key']; ?>">
                        <td class="px-4 small text-muted"><?php echo $item['id']; ?></td>
                        <td class="fw-semibold name-cell"><?php echo $item['nama']; ?></td>
                        <td><strong><?php echo $item['stok']; ?></strong> units</td>
                        <td><span class="badge <?php echo $st['css']; ?>"><?php echo $st['label']; ?></span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info text-white" onclick="editItem('<?php echo $item['id']; ?>')">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteItem('<?php echo $item['id']; ?>')">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form onsubmit="saveNewItem(event)">
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label small">Product Name</label><input type="text" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small">Quantity</label><input type="number" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small">Expiry Date</label><input type="date" class="form-control" required></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // 1. Dynamic Search & Filtering Function
    function filterTable() {
        let input = document.getElementById("searchInput").value.toLowerCase();
        let status = document.getElementById("statusFilter").value;
        let rows = document.querySelector("#inventoryTable tbody").rows;

        for (let row of rows) {
            let name = row.querySelector(".name-cell").textContent.toLowerCase();
            let rowStatus = row.getAttribute("data-status");
            
            let matchName = name.includes(input);
            let matchStatus = status === "" || rowStatus === status;

            row.style.display = (matchName && matchStatus) ? "" : "none";
        }
    }

    // 2. Delete Action Function
    function deleteItem(id) {
        if(confirm("Are you sure you want to delete stock item " + id + "?")) {
            alert("Data for " + id + " has been deleted (Simulation).");
            // Placeholder for AJAX execution to remove records from data source
        }
    }

    // 3. Edit Action Function
    function editItem(id) {
        alert("Opening edit form for ID: " + id);
    }

    // 4. Form Submission Handler (Modal)
    function saveNewItem(e) {
        e.preventDefault();
        alert("New stock saved successfully!");
        location.reload();
    }

    // 5. System Logout Handler
    function logout() {
        if(confirm("Log out now?")) {
            window.location.href = "login.php"; 
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>