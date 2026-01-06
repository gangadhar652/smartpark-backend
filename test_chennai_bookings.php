<?php
// Test Chennai Bookings Fetch
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

$conn = new mysqli("localhost", "root", "", "smartpark");

if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit();
}

$result = [];

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'chennai_bookings'");
$result["table_exists"] = ($tableCheck && $tableCheck->num_rows > 0);

if ($result["table_exists"]) {
    // Get column names
    $columns = $conn->query("SHOW COLUMNS FROM chennai_bookings");
    $columnList = [];
    $columnDetails = [];
    while ($col = $columns->fetch_assoc()) {
        $columnList[] = $col['Field'];
        $columnDetails[$col['Field']] = $col;
    }
    $result["columns"] = $columnList;
    $result["column_details"] = $columnDetails;
    
    // Required columns for the API
    $requiredColumns = ['id', 'area_name', 'booking_day', 'booking_date', 'booking_date_display', 'time_slot', 'duration_hours', 'vehicle_number', 'status', 'created_at'];
    $missingColumns = array_diff($requiredColumns, $columnList);
    $result["missing_columns"] = array_values($missingColumns);
    
    // Count total bookings
    $count = $conn->query("SELECT COUNT(*) as count FROM chennai_bookings");
    $countRow = $count->fetch_assoc();
    $result["total_bookings"] = intval($countRow['count']);
    
    // Get raw data first (all columns)
    $rawQuery = "SELECT * FROM chennai_bookings ORDER BY created_at DESC LIMIT 5";
    $rawResult = $conn->query($rawQuery);
    if ($rawResult) {
        $rawData = [];
        while ($row = $rawResult->fetch_assoc()) {
            $rawData[] = $row;
        }
        $result["raw_data_sample"] = $rawData;
    }
    
    // Try the exact query from get_all_bookings.php
    $query = "SELECT id, area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, COALESCE(status, 'confirmed') as status, created_at FROM chennai_bookings ORDER BY created_at DESC";
    $queryResult = $conn->query($query);
    
    if ($queryResult) {
        $result["query_success"] = true;
        $result["rows_returned"] = $queryResult->num_rows;
        
        $bookings = [];
        while ($row = $queryResult->fetch_assoc()) {
            $bookings[] = [
                "id" => intval($row['id'] ?? 0),
                "city" => "Chennai",
                "area_name" => $row['area_name'] ?? '',
                "booking_day" => $row['booking_day'] ?? '',
                "booking_date" => $row['booking_date'] ?? '',
                "booking_date_display" => $row['booking_date_display'] ?? '',
                "time_slot" => $row['time_slot'] ?? '',
                "duration_hours" => intval($row['duration_hours'] ?? 6),
                "vehicle_number" => $row['vehicle_number'] ?? '',
                "status" => $row['status'] ?? 'confirmed',
                "created_at" => $row['created_at'] ?? ''
            ];
        }
        $result["bookings"] = $bookings;
    } else {
        $result["query_success"] = false;
        $result["query_error"] = $conn->error;
        $result["error_code"] = $conn->errno;
    }
} else {
    $result["message"] = "Table 'chennai_bookings' does not exist";
}

$conn->close();

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>

