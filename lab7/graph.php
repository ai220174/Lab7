<?php
include "db.php";

/*
  Table structure (from earlier SQL):
  tourist_expenditure(
      id INT,
      segment VARCHAR(50),          -- 'Domestic' or 'Inbound'
      component VARCHAR(100),
      year YEAR,
      amount_rm_million INT
  )
*/

// Get only Domestic visitors, year 2011
$sql = "SELECT component, amount_rm_million 
        FROM tourist_expenditure 
        WHERE segment = 'Domestic' AND year = 2011";
$result = $conn->query($sql);

$component = [];
$amount = [];

while ($row = $result->fetch_assoc()) {
    $component[] = $row['component'];
    $amount[]    = $row['amount_rm_million'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 7 - Domestic Visitors Expenditure (2011)</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h2>Components of Expenditure by Domestic Visitors (2011)</h2>

<!-- BAR CHART -->
<canvas id="barChart" width="400" height="200"></canvas>

<!-- PIE CHART -->
<canvas id="pieChart" width="400" height="200"></canvas>

<script>
const labels = <?php echo json_encode($component); ?>;
const dataValues = <?php echo json_encode($amount); ?>;

// BAR CHART
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Expenditure (RM million)',
            data: dataValues,
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// PIE CHART
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            data: dataValues,
            backgroundColor: [
                'red','blue','green','orange','purple','brown'
            ]
        }]
    }
});
</script>

</body>
</html>
