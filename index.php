<?php

require_once "config/database.php";

$data = $conn->query("
    SELECT *
    FROM patient_data
    ORDER BY id DESC
");

$total = $conn->query("SELECT COUNT(*) total FROM patient_data")
              ->fetch_assoc()['total'];

$normal = $conn->query("
SELECT COUNT(*) total
FROM patient_data
WHERE prediction_label='NORMAL'
")->fetch_assoc()['total'];

$warning = $conn->query("
SELECT COUNT(*) total
FROM patient_data
WHERE prediction_label='WARNING'
")->fetch_assoc()['total'];

$danger = $conn->query("
SELECT COUNT(*) total
FROM patient_data
WHERE prediction_label='DANGER'
")->fetch_assoc()['total'];

$chart = $conn->query("
SELECT *
FROM patient_data
ORDER BY id DESC
LIMIT 10
");

$labels = [];
$spo2 = [];
$heart = [];

while($row = $chart->fetch_assoc()){

    $labels[] = $row['id'];
    $spo2[] = $row['spo2'];
    $heart[] = $row['heart_rate'];
}

?>

<!DOCTYPE html>
<html>
<head>

<title>SehatPantau Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f5f7fb;
}

.card-box{
    border-radius:15px;
    color:white;
    padding:20px;
}

.card1{background:#659287;}
.card2{background:#28a745;}
.card3{background:#ffc107;color:black;}
.card4{background:#dc3545;}

.table{
    background:white;
}

.badge{
    padding:8px 12px;
    font-size:14px;
}

</style>

</head>

<body>

<div class="container mt-4">

    <h1 class="text-center mb-4">
        🩺 SehatPantau Dashboard
    </h1>

    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card-box card1">
                <h5>Total Data</h5>
                <h2><?= $total ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box card2">
                <h5>Normal</h5>
                <h2><?= $normal ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box card3">
                <h5>Warning</h5>
                <h2><?= $warning ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box card4">
                <h5>Danger</h5>
                <h2><?= $danger ?></h2>
            </div>
        </div>

    </div>

    <div class="mb-4">

        <a href="api/generate_patient.php"
           class="btn btn-success">
            Generate Data
        </a>

        <a href="api/predict_patient.php"
           class="btn btn-primary">
            Prediksi AI
        </a>

    </div>

    <div class="card mb-4">
        <div class="card-body">
            <canvas id="chart"></canvas>
        </div>
    </div>

    <div class="card">

        <div class="card-header">
            Riwayat Monitoring Pasien
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>

                <tr>

                    <th>ID</th>
                    <th>Pasien</th>
                    <th>Sistolik</th>
                    <th>Diastolik</th>
                    <th>SpO2</th>
                    <th>Heart Rate</th>
                    <th>Berat</th>
                    <th>Status</th>
                    <th>Waktu</th>

                </tr>

                </thead>

                <tbody>

                <?php while($row = $data->fetch_assoc()): ?>

                    <tr>

                        <td><?= $row['id'] ?></td>

                        <td><?= $row['patient_id'] ?></td>

                        <td><?= $row['systolic'] ?></td>

                        <td><?= $row['diastolic'] ?></td>

                        <td><?= $row['spo2'] ?></td>

                        <td><?= $row['heart_rate'] ?></td>

                        <td><?= $row['weight'] ?> Kg</td>

                        <td>

                            <?php

                            if($row['prediction_label']=="NORMAL")
                                echo '<span class="badge bg-success">NORMAL</span>';

                            elseif($row['prediction_label']=="WARNING")
                                echo '<span class="badge bg-warning text-dark">WARNING</span>';

                            elseif($row['prediction_label']=="DANGER")
                                echo '<span class="badge bg-danger">DANGER</span>';

                            else
                                echo '<span class="badge bg-secondary">BELUM DIPREDIKSI</span>';

                            ?>

                        </td>

                        <td><?= $row['created_at'] ?></td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('chart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: <?= json_encode(array_reverse($labels)) ?>,

        datasets: [

        {
            label:'SpO2',
            data: <?= json_encode(array_reverse($spo2)) ?>,
            borderWidth:2
        },

        {
            label:'Heart Rate',
            data: <?= json_encode(array_reverse($heart)) ?>,
            borderWidth:2
        }

        ]

    }

});

setTimeout(function(){
    location.reload();
},10000);

</script>

</body>
</html>