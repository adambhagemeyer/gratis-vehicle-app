<?php
// sanitize output
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// price formatting
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Mileage formatting
function formatMileage($mileage) {
    return number_format($mileage) . ' miles';
}

// Vehicle data validation for edit page
function validateVehicleData($data) {
    $errors = [];
    
    if (empty($data['make'])) {
        $errors[] = 'Make is required';
    }
    
    if (empty($data['model'])) {
        $errors[] = 'Model is required';
    }
    
    if (empty($data['year']) || !is_numeric($data['year'])) {
        $errors[] = 'Valid year is required';
    }
    
    if (empty($data['price']) || !is_numeric($data['price'])) {
        $errors[] = 'Valid price is required';
    }
    
    return $errors;
}
?>