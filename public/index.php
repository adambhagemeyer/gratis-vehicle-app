<?php
require_once '../includes/config.php';

// Pagination settings
$vehicles_per_page = isset($_GET['per_page']) ? intval($_GET['per_page']) : 9;
$current_page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// validation
if ($vehicles_per_page < 1) $vehicles_per_page = 9;
if ($current_page < 1) $current_page = 1;

$offset = ($current_page - 1) * $vehicles_per_page;

$conn = getDBConnection();

// total count of vehicles
$count_sql = "SELECT COUNT(*) as total FROM vehicles WHERE vehicle_condition = 'New'";
$count_result = $conn->query($count_sql);
$total_vehicles = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_vehicles / $vehicles_per_page);

// Vehicles for current page
$sql = "SELECT * FROM vehicles WHERE vehicle_condition = 'New' ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $vehicles_per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Vehicles - Gratis Motors</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Gratis Motors</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Vehicles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>New Vehicles</h1>
            
            <!-- Items per page selector -->
            <div class="d-flex align-items-center">
                <label for="perPage" class="me-2">Show:</label>
                <select id="perPage" class="form-select form-select-sm" style="width: auto;" onchange="changePerPage(this.value)">
                    <option value="6" <?php echo $vehicles_per_page == 6 ? 'selected' : ''; ?>>6 per page</option>
                    <option value="9" <?php echo $vehicles_per_page == 9 ? 'selected' : ''; ?>>9 per page</option>
                    <option value="12" <?php echo $vehicles_per_page == 12 ? 'selected' : ''; ?>>12 per page</option>
                    <option value="24" <?php echo $vehicles_per_page == 24 ? 'selected' : ''; ?>>24 per page</option>
                </select>
            </div>
        </div>
        
        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while($vehicle = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <a href="detail.php?id=<?php echo $vehicle['id']; ?>" class="text-decoration-none">
                                <img src="<?php echo htmlspecialchars($vehicle['image_url']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?>"
                                     style="height: 250px; object-fit: cover; cursor: pointer;">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($vehicle['year'] . ' ' . $vehicle['make'] . ' ' . $vehicle['model']); ?>
                                </h5>
                                <p class="card-text">
                                    <strong class="text-primary">$<?php echo number_format($vehicle['price'], 2); ?></strong>
                                </p>
                                <p class="card-text">
                                    <small class="text-muted">Mileage: <?php echo number_format($vehicle['mileage']); ?> miles</small>
                                </p>
                                <a href="detail.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No vehicles available at this time.</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Vehicle pagination" class="mt-4">
                <ul class="pagination justify-content-center">
                    <!-- Previous button -->
                    <li class="page-item <?php echo $current_page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $current_page - 1; ?>&per_page=<?php echo $vehicles_per_page; ?>">Previous</a>
                    </li>
                    
                    <!-- Page numbers -->
                    <?php
                    // Show first page
                    if ($current_page > 3) {
                        echo '<li class="page-item"><a class="page-link" href="?page=1&per_page=' . $vehicles_per_page . '">1</a></li>';
                        if ($current_page > 4) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }
                    
                    // Show pages around current page
                    for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++):
                    ?>
                        <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&per_page=<?php echo $vehicles_per_page; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php
                    endfor;
                    
                    // Show last page
                    if ($current_page < $total_pages - 2) {
                        if ($current_page < $total_pages - 3) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '&per_page=' . $vehicles_per_page . '">' . $total_pages . '</a></li>';
                    }
                    ?>
                    
                    <!-- Next button -->
                    <li class="page-item <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $current_page + 1; ?>&per_page=<?php echo $vehicles_per_page; ?>">Next</a>
                    </li>
                </ul>
            </nav>
            
            <!-- Showing X of Y vehicles -->
            <p class="text-center text-muted">
                Showing <?php echo min($offset + 1, $total_vehicles); ?>-<?php echo min($offset + $vehicles_per_page, $total_vehicles); ?> of <?php echo $total_vehicles; ?> vehicles
            </p>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    function changePerPage(perPage) {
        window.location.href = '?page=1&per_page=' + perPage;
    }
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>