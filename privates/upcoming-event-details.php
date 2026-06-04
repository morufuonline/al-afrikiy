<?php require_once("../includes/header.php"); 

$view = nr_input("view");
$pn = nr_input("pn");

//=======================View Event Details==============================//
if(!empty($view)){
$result = $db->select("upcoming_events", "WHERE id='$view'", "*", "");

if(count_rows($result) == 1){
$row = fetch_data($result);
$event_id = $row["id"];
$user_id = $row["user_id"];
$title = $row["title"];
$venue = $row["venue"];
$details = $row["details"];
$u_event_date = sub_date($row["date"]);
$time = $row["time"];

$slide_array1 = glob("../images/upcoming-events-featured/{$event_id}_{$user_id}_event_featured_*.jpg");
$slide_array2 = glob("../images/upcoming-events-displayed/{$event_id}_{$user_id}_event_displayed_*.jpg");
$file_name = $slide_array1[0];
?>

<div class="home-body-wrapper"> 
<div class="container container2">
<div class="container-bg">
<div class="body-header2"><?php echo $title; ?></div>
</div>
</div>
</div>

<div class="home-body-wrapper"> 
<div class="container"> 

<div style="padding-bottom:20px;"><a href="<?php echo $privates; ?>upcoming-events/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link"><i class="fa fa-arrow-left"></i> Back to upcoming events gallery</a></div>


<div class="col-md-8">



<link rel="stylesheet" href="css/fotorama.css">
<script src="js/fotorama.js"></script>

<div class="col-md-12">

<div class="fotorama" data-width="600" data-ratio="3/2" data-nav="thumbs" data-thumbheight="48">
<?php $c = 0;
foreach($slide_array2 as $val){
if(file_exists($val)){
?>
<a href="images/<?php echo $val; ?>"><img src="images/<?php echo (file_exists($slide_array1[$c]))?$slide_array1[$c]:""; ?>"></a>
<?php
}
$c++;
}
?>
</div> 

</div>
<div class="col-md-12">
<h3>Description</h3>
<table class="table table-striped table-hover">
<tbody>
<tr><td style="width:80px;"><b>Venue</b></td><td><?php echo $venue; ?></td></tr>
<tr><td><b>Date</b></td><td><?php echo $u_event_date; ?></td></tr>
<tr><td><b>Time</b></td><td><?php echo $time; ?></td></tr>
<tr><td><b>Details</b></td><td><?php echo $details; ?></td></tr>
</tbody>
</table>
</div>



</div>
<div class="col-md-4">

<?php require_once("../includes/side-notice.php"); ?>

</div>

</div>
</div>

<?php 
}else{
echo "<div class=\"not-success\">No events found at the moment.</div>";
} 
}else{
echo "<div class=\"not-success\">Invalid Access</div>";
} 

require_once("../includes/footer.php"); ?>