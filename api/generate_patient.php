<?php

header("Content-Type: application/json");

require_once "../config/database.php";

$patient_id = "PATIENT-001";

$systolic = rand(90, 180);
$diastolic = rand(60, 120);
$spo2 = rand(85, 100);
$heart_rate = rand(50, 140);
$weight = rand(40, 100);

$stmt = $conn->prepare("
    INSERT INTO patient_data
    (
        patient_id,
        systolic,
        diastolic,
        spo2,
        heart_rate,
        weight
    )
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "siiiid",
    $patient_id,
    $systolic,
    $diastolic,
    $spo2,
    $heart_rate,
    $weight
);

if ($stmt->execute()) {

    echo json_encode([
        "status" => "success",
        "message" => "Data pasien berhasil dibuat",
        "data" => [
            "patient_id" => $patient_id,
            "systolic" => $systolic,
            "diastolic" => $diastolic,
            "spo2" => $spo2,
            "heart_rate" => $heart_rate,
            "weight" => $weight
        ]
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();

?>