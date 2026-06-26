<?php

header("Content-Type: application/json");

require_once "../config/database.php";

// Ambil data pasien terbaru
$sql = "SELECT * FROM patient_data ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {

    echo json_encode([
        "status" => "error",
        "message" => "Belum ada data pasien"
    ]);

    exit;
}

$patient = $result->fetch_assoc();

$projectRoot = realpath(__DIR__ . "/..");

$pythonPath = $projectRoot . "\\venv\\Scripts\\python.exe";
$scriptPath = $projectRoot . "\\ai_model\\predict.py";

// Cek file Python
if (!file_exists($pythonPath)) {

    echo json_encode([
        "status" => "error",
        "message" => "Python tidak ditemukan di: " . $pythonPath
    ]);

    exit;
}

// Cek file predict.py
if (!file_exists($scriptPath)) {

    echo json_encode([
        "status" => "error",
        "message" => "File predict.py tidak ditemukan di: " . $scriptPath
    ]);

    exit;
}

// Jalankan Python dengan parameter terpisah
$command =
    escapeshellarg($pythonPath) . " " .
    escapeshellarg($scriptPath) . " " .
    escapeshellarg($patient["systolic"]) . " " .
    escapeshellarg($patient["diastolic"]) . " " .
    escapeshellarg($patient["spo2"]) . " " .
    escapeshellarg($patient["heart_rate"]) . " " .
    escapeshellarg($patient["weight"]);

$output = shell_exec($command);

// Cek output Python
if ($output === null || trim($output) === "") {

    echo json_encode([
        "status" => "error",
        "message" => "Python tidak menghasilkan output"
    ]);

    exit;
}

$output = trim($output);

$prediction = json_decode($output, true);

// Jika output bukan JSON
if (!$prediction) {

    echo json_encode([
        "status" => "error",
        "message" => "Output Python tidak valid",
        "raw_output" => $output
    ]);

    exit;
}

// Jika Python error
if (
    isset($prediction["status"]) &&
    $prediction["status"] == "error"
) {

    echo json_encode($prediction);
    exit;
}

// Ambil label prediksi
$predictionLabel = $prediction["prediction_label"] ?? "UNKNOWN";

$predictionReason =
    "Model AI memprediksi status " .
    $predictionLabel .
    " berdasarkan tekanan darah, SpO2, heart rate, dan berat badan.";

$patientId = (int) $patient["id"];

// Simpan hasil prediksi
$stmt = $conn->prepare("
    UPDATE patient_data
    SET prediction_label = ?,
        prediction_reason = ?
    WHERE id = ?
");

$stmt->bind_param(
    "ssi",
    $predictionLabel,
    $predictionReason,
    $patientId
);

if (!$stmt->execute()) {

    echo json_encode([
        "status" => "error",
        "message" => "Gagal menyimpan prediksi",
        "error" => $stmt->error
    ]);

    exit;
}

echo json_encode([
    "status" => "success",
    "prediction_label" => $predictionLabel,
    "prediction_reason" => $predictionReason
]);

$stmt->close();
$conn->close();

?>