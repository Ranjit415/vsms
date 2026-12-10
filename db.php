<?php
$conn = mysqli_connect("localhost", "root", "", "vsms");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

function ensure_booking_payment_columns(){
    global $conn;

    $columns = mysqli_query($conn, "SHOW COLUMNS FROM bookings");
    $existing = [];

    while($column = mysqli_fetch_assoc($columns)){
        $existing[] = $column['Field'];
    }

    if(!in_array('pickup_drop', $existing, true)){
        mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN pickup_drop VARCHAR(10) NOT NULL DEFAULT 'No' AFTER pickup_address");
    }

    if(!in_array('amount', $existing, true)){
        mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER status");
    }

    if(!in_array('payment_status', $existing, true)){
        mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN payment_status VARCHAR(20) NOT NULL DEFAULT 'unpaid' AFTER amount");
    }

    if(!in_array('transaction_uuid', $existing, true)){
        mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN transaction_uuid VARCHAR(255) DEFAULT NULL AFTER payment_status");
    }

    if(!in_array('paid_at', $existing, true)){
        mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN paid_at DATETIME DEFAULT NULL AFTER transaction_uuid");
    }

    mysqli_query($conn, "UPDATE bookings SET pickup_drop = IF(pickup = 1, 'Yes', 'No') WHERE pickup_drop IS NULL OR pickup_drop = ''");
    mysqli_query($conn, "UPDATE bookings SET payment_status = 'unpaid' WHERE payment_status IS NULL OR payment_status = ''");
    mysqli_query($conn, "UPDATE bookings SET amount = CASE
        WHEN LOWER(service_type) LIKE '%full%' OR LOWER(service_type) LIKE '%premium%' OR LOWER(service_type) LIKE '%major%' THEN 3000.00
        WHEN LOWER(service_type) LIKE '%brake%' THEN 1200.00
        WHEN LOWER(service_type) LIKE '%engine%' THEN 2500.00
        WHEN LOWER(service_type) LIKE '%ac%' THEN 3500.00
        WHEN LOWER(service_type) LIKE '%inspection%' THEN 1800.00
        WHEN LOWER(service_type) LIKE '%bike%' THEN 1400.00
        WHEN LOWER(service_type) LIKE '%car%' THEN 2500.00
        WHEN LOWER(service_type) LIKE '%general%' OR LOWER(service_type) LIKE '%standard%' OR LOWER(service_type) LIKE '%regular%' THEN 2000.00
        WHEN LOWER(service_type) LIKE '%oil%' THEN 1500.00
        ELSE 1500.00
    END WHERE amount IS NULL OR amount = 0");
}

function ensure_default_services(){
    global $conn;

    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM services");
    $row = mysqli_fetch_assoc($result);

    if(($row['total'] ?? 0) == 0){
        $defaults = [
            'Oil Change',
            'Brake Check',
            'Full Service'
        ];

        foreach($defaults as $service_name){
            $safe_name = mysqli_real_escape_string($conn, $service_name);
            mysqli_query($conn, "INSERT INTO services(service_name) VALUES('$safe_name')");
        }
    }
}

ensure_booking_payment_columns();
ensure_default_services();
?>
