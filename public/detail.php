<?php
require_once '../includes/config.php';

// grab vehicle id from url
$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch vehicle details
$conn = getDBConnection();
$sql = "SELECT * FROM vehicles WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vehicle_id);
$stmt->execute();
$result = $stmt->get_result();
$vehicle = $result->fetch_assoc();

// redirect to index if vehicle not found
if (!$vehicle) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($vehicle['year'] . ' ' . $vehicle['make'] . ' ' . $vehicle['model']); ?> - Gratis Motors</title>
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
        <a href="index.php" class="btn btn-secondary mb-4">&larr; Back to Vehicles</a>
        
        <div class="row">
            <div class="col-md-6">
                <img src="<?php echo htmlspecialchars($vehicle['image_url']); ?>" 
                     class="img-fluid rounded" 
                     alt="<?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?>">
            </div>
            
            <div class="col-md-6">
                <h1><?php echo htmlspecialchars($vehicle['year'] . ' ' . $vehicle['make'] . ' ' . $vehicle['model']); ?></h1>
                
                <div class="card mt-4">
                    <div class="card-body">
                        <h3 class="text-primary mb-3">$<?php echo number_format($vehicle['price'], 2); ?></h3>
                        
                        <table class="table">
                            <tr>
                                <th>Year:</th>
                                <td><?php echo htmlspecialchars($vehicle['year']); ?></td>
                            </tr>
                            <tr>
                                <th>Make:</th>
                                <td><?php echo htmlspecialchars($vehicle['make']); ?></td>
                            </tr>
                            <tr>
                                <th>Model:</th>
                                <td><?php echo htmlspecialchars($vehicle['model']); ?></td>
                            </tr>
                            <tr>
                                <th>Condition:</th>
                                <td><span class="badge bg-success"><?php echo htmlspecialchars($vehicle['vehicle_condition']); ?></span></td>
                            </tr>
                            <tr>
                                <th>Mileage:</th>
                                <td><?php echo number_format($vehicle['mileage']); ?> miles</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h4>Description</h4>
                    <p><?php echo nl2br(htmlspecialchars($vehicle['description'])); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>