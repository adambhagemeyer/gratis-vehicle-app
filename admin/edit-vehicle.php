<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// require user to be logged in
requireLogin();

$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$success = '';
$error = '';

$conn = getDBConnection();

// form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make = $_POST['make'] ?? '';
    $model = $_POST['model'] ?? '';
    $year = $_POST['year'] ?? '';
    $price = $_POST['price'] ?? '';
    $mileage = $_POST['mileage'] ?? '';
    $condition = $_POST['vehicle_condition'] ?? 'New';
    $image_url = $_POST['image_url'] ?? '';
    $description = $_POST['description'] ?? '';
    
    // input validation
    if (empty($make) || empty($model) || empty($year) || empty($price)) {
        $error = 'Please fill in all required fields';
    } else {
        // vehicle update
        $sql = "UPDATE vehicles SET make = ?, model = ?, year = ?, price = ?, mileage = ?, vehicle_condition = ?, image_url = ?, description = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssidisssi", $make, $model, $year, $price, $mileage, $condition, $image_url, $description, $vehicle_id);        
        if ($stmt->execute()) {
            $success = 'Vehicle updated successfully!';
        } else {
            $error = 'Error updating vehicle: ' . $conn->error;
        }
        
        $stmt->close();
    }
}

// Get vehicle details
$sql = "SELECT * FROM vehicles WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vehicle_id);
$stmt->execute();
$result = $stmt->get_result();
$vehicle = $result->fetch_assoc();

// redirect to dashboard if vehicle not found
if (!$vehicle) {
    header('Location: dashboard.php');
    exit();
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vehicle - Gratis Motors</title>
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
    <div class="container my-4">
        <div class="row mb-4">
            <div class="col">
                <a href="dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
                <h1>Edit Vehicle</h1>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="edit-vehicle.php?id=<?php echo $vehicle_id; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="make" class="form-label">Make <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="make" name="make" 
                                   value="<?php echo htmlspecialchars($vehicle['make']); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="model" name="model" 
                                   value="<?php echo htmlspecialchars($vehicle['model']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="year" name="year" 
                                   value="<?php echo htmlspecialchars($vehicle['year']); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" 
                                   value="<?php echo htmlspecialchars($vehicle['price']); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="mileage" class="form-label">Mileage</label>
                            <input type="number" class="form-control" id="mileage" name="mileage" 
                                   value="<?php echo htmlspecialchars($vehicle['mileage']); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_condition" class="form-label">Condition</label>
                            <select class="form-select" id="vehicle_condition" name="vehicle_condition">
                                <option value="New" <?php echo $vehicle['vehicle_condition'] === 'New' ? 'selected' : ''; ?>>New</option>
                                <option value="Used" <?php echo $vehicle['vehicle_condition'] === 'Used' ? 'selected' : ''; ?>>Used</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="image_url" class="form-label">Image URL</label>
                            <input type="url" class="form-control" id="image_url" name="image_url" 
                                   value="<?php echo htmlspecialchars($vehicle['image_url']); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($vehicle['description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Vehicle</button>
                    </div>
                </form>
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