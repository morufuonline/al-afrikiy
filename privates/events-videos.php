<?php require_once("../includes/header.php"); ?>

<div class="home-body-wrapper"> 
<div class="container container2">
<div class="container-bg">
<div class="body-header2">Past Events Videos</div>
</div>
</div>
</div>

<div class="home-body-wrapper"> 
<div class="container"> 

<div class="col-md-8">


<?php 
$result = $db->select("events_videos", "", "*", "ORDER BY id DESC");

$per_view = 1;
$page_link = "{$privates}events-videos/pn/";
$link_suffix = "/";
$style_class = "general-link";
page_numbers();

if(count_rows($result) > 0){
?>
<?php
$c = 0;
while($row = fetch_data($result)){
$c++;
if($c>$sub1*$per_view && $c<=$pn*$per_view){
$title = $row["title"];
$link = $row["link"];
?>
<div><?php echo $title; ?></div>
<div>
<iframe src="<?php echo $link; ?>" frameborder="0" style="border:0px; height:400px;width:100%;" allowfullscreen></iframe>
</div>
<?php
}
}
?>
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