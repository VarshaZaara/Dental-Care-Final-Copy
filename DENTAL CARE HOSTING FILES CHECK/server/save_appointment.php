<?php
// server/save_appointment.php
ob_start();
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('Asia/Kolkata');

// Allow only POST requests originating from your own domain
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

$allowedHosts = ['premsdentalcare.in', 'www.premsdentalcare.in', 'localhost', '127.0.0.1'];
$origin       = $_SERVER['HTTP_ORIGIN'] ?? '';
$referer      = $_SERVER['HTTP_REFERER'] ?? '';
$sourceUrl    = $origin !== '' ? $origin : $referer;
$sourceHost   = parse_url($sourceUrl, PHP_URL_HOST);

if (empty($sourceHost) || !in_array(strtolower($sourceHost), $allowedHosts, true)) {
    ob_clean();
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Forbidden origin']);
    exit;
}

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

if (!preg_match('/^(\+91|91)?[6-9]\d{9}$/', $cleanedPhone)) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid phone number format']);
    exit;
}

if ($patientEmail !== null && !filter_var($patientEmail, FILTER_VALIDATE_EMAIL)) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid email address']);
    exit;
}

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
    error_log('Appointment Save Error: ' . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Unable to save appointment at this time']);
    exit;
}
