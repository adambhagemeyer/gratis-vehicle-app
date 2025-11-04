<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// require user to be logged in
requireLogin();

// Logout handling
if (isset($_GET['logout'])) {
    logout();
}

// get all vehicles
$conn = getDBConnection();
$sql = "SELECT * FROM vehicles ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gratis Motors</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Gratis Motors - Admin</a>
            <div class="d-flex">
                <span class="navbar-text me-3">
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="dashboard.php?logout=1" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid my-4">
        <div class="row mb-4">
            <div class="col">
                <h1>Vehicle Dashboard</h1>
                <p class="text-muted">Manage all vehicles in your inventory</p>
            </div>
        </div>

        <!-- Vehicles Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Year</th>
                                <th>Make</th>
                                <th>Model</th>
                                <th>Price</th>
                                <th>Mileage</th>
                                <th>Condition</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while($vehicle = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $vehicle['id']; ?></td>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($vehicle['image_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($vehicle['make']); ?>" 
                                                 style="width: 60px; height: 40px; object-fit: cover;">
                                        </td>
                                        <td><?php echo htmlspecialchars($vehicle['year']); ?></td>
                                        <td><?php echo htmlspecialchars($vehicle['make']); ?></td>
                                        <td><?php echo htmlspecialchars($vehicle['model']); ?></td>
                                        <td>$<?php echo number_format($vehicle['price'], 2); ?></td>
                                        <td><?php echo number_format($vehicle['mileage']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $vehicle['vehicle_condition'] === 'New' ? 'success' : 'secondary'; ?>">
                                                <?php echo htmlspecialchars($vehicle['vehicle_condition']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="edit-vehicle.php?id=<?php echo $vehicle['id']; ?>" 
                                               class="btn btn-sm btn-primary">Edit</a>
                                            <a href="../public/detail.php?id=<?php echo $vehicle['id']; ?>" 
                                               class="btn btn-sm btn-secondary" 
                                               target="_blank">View</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No vehicles found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>