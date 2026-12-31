
<?php
// server/save_appointment.php
ob_start();
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('Asia/Kolkata');

require 'db.php';

// Active Google Apps Script Web App URL
$GOOGLE_SCRIPT_URL = "https://script.google.com/macros/s/AKfycbxn7IU7i5QF1q0-7BkNmftqMYj5HwQtf37zhc88x0zd9bYu30TpRSh00iEuG1CovJJu/exec";

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data || empty(trim($data['patient_name'] ?? '')) || empty(trim($data['patient_phone'] ?? ''))) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required patient details']);
    exit;
}

$sourcePage    = trim($data['source_page'] ?? 'Appointment Page');
$patientName   = trim($data['patient_name']);
$cleanedPhone  = preg_replace('/[\s\-()]/', '', trim($data['patient_phone']));
$patientEmail  = !empty($data['patient_email']) ? trim($data['patient_email']) : null;
$treatment     = trim($data['treatment'] ?? 'General Dentistry');
$specialist    = trim($data['specialist'] ?? 'Any Available Specialist');
$preferredDate = !empty($data['preferred_date']) ? $data['preferred_date'] : date('Y-m-d');
$timeSlot      = !empty($data['time_slot']) ? trim($data['time_slot']) : null;
$rawMessage    = $data['message'] ?? ($data['patient_message'] ?? '');
$message       = trim($rawMessage) !== '' ? trim($rawMessage) : null;
$price         = isset($data['price']) && $data['price'] !== '' ? (float)$data['price'] : null;

try {
    // 1. SAVE TO MYSQL DATABASE
    $stmt = $pdo->prepare("
        INSERT INTO appointments 
        (source_page, patient_name, patient_phone, patient_email, treatment, specialist, preferred_date, time_slot, status, price, message) 
        VALUES (:source_page, :patient_name, :patient_phone, :patient_email, :treatment, :specialist, :preferred_date, :time_slot, 'Pending', :price, :message)
    ");

    $stmt->execute([
        ':source_page'    => $sourcePage,
        ':patient_name'   => $patientName,
        ':patient_phone'  => $cleanedPhone,
        ':patient_email'  => $patientEmail,
        ':treatment'      => $treatment,
        ':specialist'     => $specialist,
        ':preferred_date' => $preferredDate,
        ':time_slot'      => $timeSlot,
        ':price'          => $price,
        ':message'        => $message,
    ]);

    $insertId = $pdo->lastInsertId();

    // 2. SYNC TO GOOGLE SHEET VIA SERVER-SIDE CURL
    $sheetStatus = 'curl_disabled';
    if (!empty($GOOGLE_SCRIPT_URL) && function_exists('curl_init')) {
        $sheetPayload = json_encode([
            'mysql_id'       => $insertId,
            'source_page'    => $sourcePage,
            'patient_name'   => $patientName,
            'patient_phone'  => $cleanedPhone,
            'patient_email'  => $patientEmail ?? '',
            'treatment'      => $treatment,
            'specialist'     => $specialist,
            'preferred_date' => $preferredDate,
            'time_slot'      => $timeSlot ?? '',
            'status'         => 'Pending',
            'price'          => $price ?? '',
            'message'        => $message ?? ''
        ]);

        $ch = curl_init($GOOGLE_SCRIPT_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $sheetPayload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: text/plain;charset=utf-8']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);

        $response  = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        $sheetStatus = $curlError ? ('curl_error: ' . $curlError) : $response;
    }

    ob_clean();
    echo json_encode([
        'status'       => 'success',
        'insert_id'    => $insertId,
        'sheet_status' => $sheetStatus
    ]);
    exit;
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}
