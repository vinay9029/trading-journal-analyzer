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