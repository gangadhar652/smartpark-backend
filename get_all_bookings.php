<?php
// Get all bookings from all cities (Chennai, Hyderabad, Bangalore, Mumbai)
ob_start();

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_clean();
    http_response_code(200);
    exit;
}

ob_clean();

// Create database connections for each city
$chennai_conn = new mysqli("localhost", "root", "", "smartpark");
$hyderabad_conn = new mysqli("localhost", "root", "", "smartpark");
$bangalore_conn = new mysqli("localhost", "root", "", "smartpark");
$mumbai_conn = new mysqli("localhost", "root", "", "smartpark");
$mumbai_ev_conn = new mysqli("localhost", "root", "", "smartpark");
$delhi_ev_conn = new mysqli("localhost", "root", "", "smartpark");
$bangalore_ev_conn = new mysqli("localhost", "root", "", "smartpark");
$pune_ev_conn = new mysqli("localhost", "root", "", "smartpark");

$all_bookings = [];

// Fetch Chennai bookings
if ($chennai_conn && !$chennai_conn->connect_error) {
    $tableCheck = $chennai_conn->query("SHOW TABLES LIKE 'chennai_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        // Check which columns exist
        $columnsQuery = $chennai_conn->query("SHOW COLUMNS FROM chennai_bookings");
        $existingColumns = [];
        while ($col = $columnsQuery->fetch_assoc()) {
            $existingColumns[] = $col['Field'];
        }
        
        // Build query with only existing columns
        $selectFields = [];
        if (in_array('id', $existingColumns)) $selectFields[] = 'id';
        if (in_array('area_name', $existingColumns)) $selectFields[] = "COALESCE(area_name, '') as area_name";
        if (in_array('booking_day', $existingColumns)) $selectFields[] = "COALESCE(booking_day, '') as booking_day";
        if (in_array('booking_date', $existingColumns)) $selectFields[] = "COALESCE(booking_date, '') as booking_date";
        if (in_array('booking_date_display', $existingColumns)) $selectFields[] = "COALESCE(booking_date_display, '') as booking_date_display";
        if (in_array('time_slot', $existingColumns)) $selectFields[] = "COALESCE(time_slot, '') as time_slot";
        if (in_array('duration_hours', $existingColumns)) $selectFields[] = "COALESCE(duration_hours, 6) as duration_hours";
        if (in_array('vehicle_number', $existingColumns)) $selectFields[] = "COALESCE(vehicle_number, '') as vehicle_number";
        if (in_array('status', $existingColumns)) $selectFields[] = "COALESCE(status, 'confirmed') as status";
        if (in_array('created_at', $existingColumns)) $selectFields[] = "COALESCE(created_at, NOW()) as created_at";
        
        if (count($selectFields) > 0) {
            $query = "SELECT " . implode(", ", $selectFields) . " FROM chennai_bookings ORDER BY created_at DESC";
            $result = $chennai_conn->query($query);
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $all_bookings[] = [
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
            }
        }
    }
}

// Fetch Hyderabad bookings
if ($hyderabad_conn && !$hyderabad_conn->connect_error) {
    $tableCheck = $hyderabad_conn->query("SHOW TABLES LIKE 'hyderabad_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        // Check which columns exist
        $columnsQuery = $hyderabad_conn->query("SHOW COLUMNS FROM hyderabad_bookings");
        $existingColumns = [];
        while ($col = $columnsQuery->fetch_assoc()) {
            $existingColumns[] = $col['Field'];
        }
        
        // Build query with only existing columns
        $selectFields = [];
        if (in_array('id', $existingColumns)) $selectFields[] = 'id';
        if (in_array('area_name', $existingColumns)) $selectFields[] = "COALESCE(area_name, '') as area_name";
        if (in_array('booking_day', $existingColumns)) $selectFields[] = "COALESCE(booking_day, '') as booking_day";
        if (in_array('booking_date', $existingColumns)) $selectFields[] = "COALESCE(booking_date, '') as booking_date";
        if (in_array('booking_date_display', $existingColumns)) $selectFields[] = "COALESCE(booking_date_display, '') as booking_date_display";
        if (in_array('time_slot', $existingColumns)) $selectFields[] = "COALESCE(time_slot, '') as time_slot";
        if (in_array('duration_hours', $existingColumns)) $selectFields[] = "COALESCE(duration_hours, 6) as duration_hours";
        if (in_array('vehicle_number', $existingColumns)) $selectFields[] = "COALESCE(vehicle_number, '') as vehicle_number";
        if (in_array('status', $existingColumns)) $selectFields[] = "COALESCE(status, 'confirmed') as status";
        if (in_array('created_at', $existingColumns)) $selectFields[] = "COALESCE(created_at, NOW()) as created_at";
        
        if (count($selectFields) > 0) {
            $query = "SELECT " . implode(", ", $selectFields) . " FROM hyderabad_bookings ORDER BY created_at DESC";
            $result = $hyderabad_conn->query($query);
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $all_bookings[] = [
                        "id" => intval($row['id'] ?? 0),
                        "city" => "Hyderabad",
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
            }
        }
    }
}

// Fetch Bangalore bookings
if ($bangalore_conn && !$bangalore_conn->connect_error) {
    $tableCheck = $bangalore_conn->query("SHOW TABLES LIKE 'bangalore_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $result = $bangalore_conn->query("SELECT id, area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, status, created_at FROM bangalore_bookings ORDER BY created_at DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $all_bookings[] = [
                    "id" => intval($row['id']),
                    "city" => "Bangalore",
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
        }
    }
}

// Fetch Mumbai bookings
if ($mumbai_conn && !$mumbai_conn->connect_error) {
    $tableCheck = $mumbai_conn->query("SHOW TABLES LIKE 'mumbai_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $result = $mumbai_conn->query("SELECT id, area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, status, created_at FROM mumbai_bookings ORDER BY created_at DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $all_bookings[] = [
                    "id" => intval($row['id']),
                    "city" => "Mumbai",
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
        }
    }
}

// Fetch Mumbai EV bookings
if ($mumbai_ev_conn && !$mumbai_ev_conn->connect_error) {
    $tableCheck = $mumbai_ev_conn->query("SHOW TABLES LIKE 'mumbai_ev_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $result = $mumbai_ev_conn->query("SELECT id, area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, status, created_at FROM mumbai_ev_bookings ORDER BY created_at DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $all_bookings[] = [
                    "id" => intval($row['id']),
                    "city" => "Mumbai EV",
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
        }
    }
}

// Fetch Delhi EV bookings
if ($delhi_ev_conn && !$delhi_ev_conn->connect_error) {
    $tableCheck = $delhi_ev_conn->query("SHOW TABLES LIKE 'delhi_ev_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $result = $delhi_ev_conn->query("SELECT id, area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, status, created_at FROM delhi_ev_bookings ORDER BY created_at DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $all_bookings[] = [
                    "id" => intval($row['id']),
                    "city" => "Delhi EV",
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
        }
    }
}

// Fetch Bangalore EV bookings
if ($bangalore_ev_conn && !$bangalore_ev_conn->connect_error) {
    $tableCheck = $bangalore_ev_conn->query("SHOW TABLES LIKE 'bangalore_ev_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $result = $bangalore_ev_conn->query("SELECT id, area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, status, created_at FROM bangalore_ev_bookings ORDER BY created_at DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $all_bookings[] = [
                    "id" => intval($row['id']),
                    "city" => "Bangalore EV",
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
        }
    }
}

// Fetch Pune EV bookings
if ($pune_ev_conn && !$pune_ev_conn->connect_error) {
    $tableCheck = $pune_ev_conn->query("SHOW TABLES LIKE 'pune_ev_bookings'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $result = $pune_ev_conn->query("SELECT id, area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, status, created_at FROM pune_ev_bookings ORDER BY created_at DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $all_bookings[] = [
                    "id" => intval($row['id']),
                    "city" => "Pune EV",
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
        }
    }
}

// Sort all bookings by created_at (newest first)
usort($all_bookings, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

ob_clean();
echo json_encode([
    "status" => "success",
    "bookings" => $all_bookings,
    "count" => count($all_bookings)
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

// Close connections
if ($chennai_conn) $chennai_conn->close();
if ($hyderabad_conn) $hyderabad_conn->close();
if ($bangalore_conn) $bangalore_conn->close();
if ($mumbai_conn) $mumbai_conn->close();
if ($mumbai_ev_conn) $mumbai_ev_conn->close();
if ($delhi_ev_conn) $delhi_ev_conn->close();
if ($bangalore_ev_conn) $bangalore_ev_conn->close();
if ($pune_ev_conn) $pune_ev_conn->close();

exit();
?>

