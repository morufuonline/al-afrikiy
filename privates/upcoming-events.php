<?php require_once("../includes/header.php"); ?>

<div class="home-body-wrapper"> 
<div class="container container2">
<div class="container-bg">
<div class="body-header2">Upcoming Events Gallery</div>
</div>
</div>
</div>

<div class="home-body-wrapper"> 
<div class="container"> 

<div class="col-md-8">


<?php 
$result = $db->select("upcoming_events", "WHERE date >= '$date'", "*", "ORDER BY date ASC");

$per_view = 10;
$page_link = "{$privates}upcoming-events/pn/";
$link_suffix = "/";
$style_class = "general-link";
page_numbers();

if(count_rows($result) > 0){
?>
<div class="past-events-wrapper">
<?php
$c = 0;
while($row = fetch_data($result)){
$c++;
if($c>$sub1*$per_view && $c<=$pn*$per_view){

$event_id = $row["id"];
$user_id = $row["user_id"];
$title = $row["title"];
$u_event_date = sub_date($row["date"]);
$file_array1 = glob("images/upcoming-events-featured/{$event_id}_{$user_id}_event_featured_*.jpg");
$file_array2 = ($file_array1)?$file_array1:glob("../images/upcoming-events-featured/{$event_id}_{$user_id}_event_featured_*.jpg");
$file_name = "";
if($file_array1){
$file_name = $file_array1[0];
}else if($file_array2){
$file_name = "images/" . $file_array2[0];
}else{
$file_name = "images/post.jpg";
}

if($c == 3){
?>
</div>
<div class="past-events-wrapper">
<?php
}
?>
<div class="past-events-inner">
<div class="event-img"><a href="<?php echo $privates; ?>upcoming-event-details/view/<?php echo $event_id; ?>/pn/1/"><img src="<?php echo $file_name; ?>" /></a></div>
<div class="event-title"><a href="<?php echo $privates; ?>upcoming-event-details/view/<?php echo $event_id; ?>/pn/1/"><?php echo "{$title} on {$u_event_date}"; ?></a></div>
</div>
<?php
}
}
?>
</div>
<?php
echo ($last_page>1)?"<div class=\"page-nos\">" . $center_pages . "</div>":"";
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