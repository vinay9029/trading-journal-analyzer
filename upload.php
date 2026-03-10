<?php

$target = "uploads/" . basename($_FILES["journal"]["name"]);

if (move_uploaded_file($_FILES["journal"]["tmp_name"], $target)) {

    chdir(__DIR__);

    $output = shell_exec("py analyze.py");

    $data = json_decode($output, true);

} else {

    echo "Upload failed.";
}

?>



<!DOCTYPE html>
<html>

<head>
<title>Trading Journal Results</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<h1>Trading Performance Dashboard</h1>

<div class="dashboard">

<div class="card blue">
<p>Total Trades</p>
<h2><?php echo $data['total_trades']; ?></h2>
</div>

<div class="card green">
<p>Wins</p>
<h2><?php echo $data['winning_trades']; ?></h2>
</div>

<div class="card red">
<p>Losses</p>
<h2><?php echo $data['losing_trades']; ?></h2>
</div>

<div class="card yellow">
<p>Win Rate</p>
<h2><?php echo $data['win_rate']; ?>%</h2>
</div>

</div>

<h2><center>Profit by Pair</center></h2>

<table>
<?php
foreach($data['pair_profit'] as $pair => $profit){
echo "<tr><td>$pair</td><td>$profit</td></tr>";
}
?>
</table>

<div class="graph-container">

<div class="chart-box">
<h3>Profit by Pair</h3>
<canvas id="pairChart"></canvas>
</div>

<div class="chart-box">
<h3>Win vs Loss</h3>
<canvas id="winLossChart"></canvas>
</div>

</div>

<h2><center>Profit by Setup<center></h2>

<table>
<?php
foreach($data['setup_profit'] as $setup => $profit){
echo "<tr><td>$setup</td><td>$profit</td></tr>";
}
?>
</table>

<h2>Equity Curve</h2>
<canvas id="equityChart"></canvas>

<script>

const pairData = <?php echo json_encode($data['pair_profit']); ?>;

const labels = Object.keys(pairData);
const profits = Object.values(pairData);

const pairCtx = document.getElementById('pairChart').getContext('2d');

new Chart(pairCtx,{
type:'bar',
data:{
labels:labels,
datasets:[{
label:'Profit by Pair',
data:profits,
backgroundColor:['#22c55e','#3b82f6','#f59e0b','#ef4444']
}]
}
});

</script>

<script>

const winLossCtx = document.getElementById('winLossChart').getContext('2d');

new Chart(winLossCtx,{
type:'pie',
data:{
labels:['Wins','Losses'],
datasets:[{
data:[<?php echo $data['wins']; ?>,<?php echo $data['loss']; ?>],
backgroundColor:['#22c55e','#ef4444']
}]
}
});

</script>

<script>

const equityData = <?php echo json_encode($data['equity_curve']); ?>;

const equityCtx = document.getElementById('equityChart').getContext('2d');

const gradient = equityCtx.createLinearGradient(0,0,0,equityCtx.canvas.height);
gradient.addColorStop(0,"rgba(176, 120, 0, 0.4)");
gradient.addColorStop(1,"rgba(34,197,94,0.05)");

new Chart(equityCtx,{
type:'line',
data:{
labels:equityData.map((_,i)=>"Trade "+(i+1)),
datasets:[{
label:'Equity Curve',
data:equityData,
borderColor:'#16a34a',
backgroundColor:gradient,
fill:true,
tension:0.4,
borderWidth:3,
pointBackgroundColor:'#ffffff',
pointBorderColor:'#16a34a',
pointRadius:5
}]
},
options:{
responsive:true,
plugins:{
legend:{labels:{color:"white"}}
},
scales:{
x:{ticks:{color:"white"}},
y:{ticks:{color:"white"}}
}
}
});

</script>
<script>
    const winLossCtx = document.getElementById('winLossChart').getContext('2d');

    new Chart(winLossCtx,{
    type:'pie',
    data:{
    labels:['Wins','Losses'],
    datasets:[{
    data:[
    <?php echo $data['winning_trades']; ?>,
     <?php echo $data['losing_trades']; ?>
 ],
  backgroundColor:[
  '#22c55e',
  '#ef4444'
  ]
 }]
 }
 });
</script>
<div class="card blue">
<p>Best Pair</p>
<h2><?php echo $data['best_pair']; ?></h2>
</div>

<div class="card red">
<p>Worst Pair</p>
<h2><?php echo $data['worst_pair']; ?></h2>
</div>

<div class="card yellow">
<p>Avg Pair</p>
<h2><?php echo $data['avg_pair']; ?></h2>
</div>
<style>
    .card {
  border-radius: 8px;
  padding: 20px;
  margin: 15px auto;
  max-width: 600px;
  font-family: "Segoe UI", Arial, sans-serif;
  font-size: 16px;
  line-height: 1.5;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  border: 1px solid #e0e0e0;
}

.card.yellow {
  background-color: #fffbea; /* soft yellow */
  border-left: 6px solid #f4d03f; /* accent stripe */
}

.card h1, .card h2, .card h3 {
  margin-top: 0;
  color: #333;
  font-weight: 600;
}

.card p {
  margin: 0 0 10px;
  color: #555;
}

.card button {
  display: inline-block;
  padding: 10px 18px;
  background-color: #f4d03f;
  color: #333;
  border: none;
  border-radius: 4px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.card button:hover {
  background-color: #d4ac0d;
}

.card {
  border-radius: 8px;
  padding: 20px;
  margin: 15px auto;
  max-width: 600px;
  font-family: "Segoe UI", Arial, sans-serif;
  font-size: 16px;
  line-height: 1.5;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  border: 1px solid #e0e0e0;
}

.card.red {
  background-color: #fff5f5; /* soft red background */
  border-left: 6px solid #e74c3c; /* bold red accent stripe */
}

.card h1, .card h2, .card h3 {
  margin-top: 0;
  color: #333;
  font-weight: 600;
}

.card p {
  margin: 0 0 10px;
  color: #555;
}

.card button {
  display: inline-block;
  padding: 10px 18px;
  background-color: #e74c3c;
  color: #fff;
  border: none;
  border-radius: 4px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.card button:hover {
  background-color: #c0392b;
}

.card {
  border-radius: 8px;
  padding: 20px;
  margin: 15px auto;
  max-width: 600px;
  font-family: "Segoe UI", Arial, sans-serif;
  font-size: 16px;
  line-height: 1.5;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  border: 1px solid #e0e0e0;
}

.card.blue {
  background-color: #f5f9ff; /* soft blue background */
  border-left: 6px solid #3498db; /* professional blue accent stripe */
}

.card h1, .card h2, .card h3 {
  margin-top: 0;
  color: #333;
  font-weight: 600;
}

.card p {
  margin: 0 0 10px;
  color: #555;
}

.card button {
  display: inline-block;
  padding: 10px 18px;
  background-color: #3498db;
  color: #fff;
  border: none;
  border-radius: 4px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.card button:hover {
  background-color: #2c80b4;
}

</style>
</body>
</html>