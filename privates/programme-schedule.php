<?php require_once("../includes/header.php"); ?>

<div class="home-body-wrapper"> 
<div class="container container2">
<div class="container-bg">
<div class="body-header2">Programme Schedule</div>
</div>
</div>
</div>

<div class="home-body-wrapper"> 
<div class="container"> 

<div class="col-md-8">

<?php 
$result = $db->select("programme_schedule", "WHERE date >= '$date'", "*", "ORDER BY date ASC");
if(count_rows($result) > 0){
?>
<table class="table table-hover table-striped">
<thead>
<tr><th style="width:100px"><b>Date</b></th><th style="width:100px"><b>Time</b></th><th><b>Programme</b></th></tr>
</thead>
<tbody>
<?php
while($row = fetch_data($result)){
$title = $row["title"];
$schedule_date = min_sub_date($row["date"]);
$time = $row["time"];
?>
<tr><td><?php echo $schedule_date; ?></td><td><?php echo $time; ?></td><td><?php echo $title; ?></td></tr>
<?php
}
?>
</tbody>
</table>
<?php
}else{
echo "<div class=\"not-success\">Coming soon...</div>";
}
?>


</div>
<div class="col-md-4">

<?php require_once("../includes/side-notice.php"); ?>

</div>

</div>
</div>

<?php require_once("../includes/footer.php"); ?>