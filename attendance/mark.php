<?php
session_start();
include("../config/db.php");

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "student") {
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access."
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$studentId = (int)($data["studentId"] ?? 0);
$sessionId = trim($data["sessionId"] ?? "");

if ($studentId !== (int)$_SESSION["user_id"]) {
    echo json_encode([
        "success" => false,
        "message" => "Session mismatch."
    ]);
    exit;
}

if (empty($sessionId)) {
    echo json_encode([
        "success" => false,
        "message" => "Missing session ID."
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT id, expires_at FROM sessions WHERE session_id = ?");
$stmt->bind_param("s", $sessionId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid session."
    ]);
    exit;
}

$session = $result->fetch_assoc();

if (time() > (int)$session["expires_at"]) {
    echo json_encode([
        "success" => false,
        "message" => "QR code has expired."
    ]);
    exit;
}

$checkStmt = $conn->prepare("SELECT id FROM attendance WHERE student_id = ? AND session_id = ?");
$checkStmt->bind_param("is", $studentId, $sessionId);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Attendance already marked for this session."
    ]);
    exit;
}

$scannedAt = time();
$insertStmt = $conn->prepare("INSERT INTO attendance (student_id, session_id, scanned_at) VALUES (?, ?, ?)");
$insertStmt->bind_param("isi", $studentId, $sessionId, $scannedAt);

if ($insertStmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Attendance recorded successfully."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to save attendance."
    ]);
}
?>