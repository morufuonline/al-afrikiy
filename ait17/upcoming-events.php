<?php if(!isset($_REQUEST["gh"])){ include_once("../includes/admin-header.php"); 
}else{ 
include_once("../includes/gen-header.php");
} ?>

<?php
$view = nr_input("view");
$edit = nr_input("edit");
$add = nr_input("add");
$change = nr_input("change");
$pn = nr_input("pn");

$title = tp_input("title");
$venue = tp_input("venue");
$details = tp_input("details");
$date = tp_input("date");
$time = tp_input("time");

////////////// Add or Update event //////////////////////////////
if($_SERVER['REQUEST_METHOD'] == "POST" && (!empty($add) || !empty($edit)) && !empty($title) && !empty($venue) && !empty($details) && !empty($date) && date_valid($date) && !empty($time)){

///////////////////
if(!empty($add) && (!isset($_SESSION["event_img"]) || empty($_SESSION["event_img"]))){

echo "<div class='not-success'>Atleast, one event picture must be uploaded.</div>";

}else{

$data_array = array(
"title" => $title,
"venue" => $venue,
"date" => $date,
"time" => $time,
"details" => $details
);

if(!empty($add)){
$data_array += array("user_id" => $id, "date_posted" => $date_time); 
$act = $db->insert2($data_array, "upcoming_events");
}else if(!empty($edit)){
$act = $db->update($data_array, "upcoming_events", "id = '$edit'");
}

if($act){
$error = 0;

$posted_id = "";
if(!empty($add)){
$posted_id = in_table("id","upcoming_events","WHERE user_id = '{$id}' AND date_posted = '{$date_time}'","id");
}else if(!empty($edit)){
$posted_id = $edit;
}

if(isset($_SESSION["event_img"]) && !empty($_SESSION["event_img"]) && count($_SESSION["event_img"]) > 0){
foreach($_SESSION["event_img"] as $val){
$img_array1 = glob("../images/events-temp/{$id}_event_displayed_{$val}_*.jpg");
$img1 = $img_array1[0];
$img_array2 = glob("../images/events-temp/{$id}_event_featured_{$val}_*.jpg");
$img2 = $img_array2[0];
copy($img1,"../images/upcoming-events-displayed/{$posted_id}_{$id}_event_displayed_{$val}_{$rand}.jpg");
copy($img2,"../images/upcoming-events-featured/{$posted_id}_{$id}_event_featured_{$val}_{$rand}.jpg");
unlink($img1);
unlink($img2);
}
$_SESSION["event_img"] = NULL;
unset($_SESSION["event_img"]);
}

echo "<div class='success'>Event successfully saved.</div>";
}else{
echo "<div class='not-success'>Error occured.</div>";
}

}
//////////////

}

if($_SERVER['REQUEST_METHOD'] == "POST" && (!empty($add) || !empty($edit)) && (empty($title) || empty($venue) || empty($details) || empty($date) || empty($time))){
echo "<div class='not-success'>Not submitted! All the fields are required.</div>";
}else if($_SERVER['REQUEST_METHOD'] == "POST" && (!empty($add) || !empty($edit)) && !date_valid($date)){
echo "<div class='not-success'>Not submitted! Invalid date format. Required Format: YYYY-MM-DD.</div>";
}

/////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST["delete"]) && isset($_POST["del"])){
$i = 0;
if(is_array($_POST["del"])){
foreach ($_POST["del"] as $k => $c) {
if($c != ""){ 
$c = testQty($c);

$user_id = in_table("user_id","upcoming_events","WHERE id = '{$c}'","user_id");
$pic_array1 = glob("../images/upcoming-events-displayed/{$c}_{$user_id}_event_displayed_*.jpg");
$pic_array2 = glob("../images/upcoming-events-featured/{$c}_{$user_id}_event_featured_*.jpg");

if(!empty($pic_array1) && count($pic_array1) > 0){
$incre = 0;
foreach ($pic_array1 as $filename) {
if(file_exists($filename)){
unlink($filename);
}
if(file_exists($pic_array2[$incre])){
unlink($pic_array2[$incre]);
}
$incre++;
}	
}

$act = $db->delete("upcoming_events", "id = '$c'");	
$i++;			
}else{
continue;
}
}

if($act){
echo "<div class='success'>{$i} event(s) successfully deleted.</div>";
}else{
echo "<div class='not-success'>Error. Unable to delete event(s).</div>";
}

}else{
echo "<div class='not-success'>Atleast one event must be selected.</div>";
}
}

////////////////////////////////////////////////////******************************//////////////

$result = $db->select("upcoming_events", "", "*", "ORDER BY id DESC");

$per_view = 20;
$page_link = "{$admin}upcoming-events/pn/";
$link_suffix = "/";
$style_class = "general-link";
page_numbers();
?>

<?php
if(empty($change) && empty($view) && (empty($edit)||(!empty($edit)&&$error==0)) && (empty($add)||(!empty($add)&&$error==0)) ){
?>

<div class="page-title">Upcoming Events <a href="<?php echo $admin; ?>upcoming-events/add/1/" class="btn gen-btn general-link float-right">New Event</a></div>

<?php
$c = 0;
$d = 0;
if(count_rows($result) > 0){
?>
<form action="<?php echo $admin; ?>upcoming-events/" class="general-form" id="form-div" method="post" runat="server" autocomplete="off" enctype="multipart/form-data" style="overflow-x:auto;">
<input type="hidden" name="pn" value="<?php echo $pn; ?>"> 
<input type="hidden" name="gh" value="1"> 
<input type="hidden" name="delete" value="1"> 
<table class="table table-striped table-hover">
<thead>
<tr class="gen-title">
<th>ID</th>
<th>Date</th>
<th>Time</th>
<th>Title</th>
<th>Venue</th>
<th>Pictures</th>
<th>Update</th>
<th>More</th>
<th style="width:30px;"><input type="checkbox" name="sel_all" id="delG" class="sel-group" value=""></th>
</tr>
</thead>
<tbody>
<?php
while($row = fetch_data($result)){
$c++;
if($c>$sub1*$per_view && $c<=$pn*$per_view){
$event_id = $row["id"];
$title = $row["title"];
$venue = $row["venue"];
$date = min_sub_date($row["date"]);
$time = $row["time"];
?>
<tr>
<td><?php echo $event_id; ?></td>
<td><?php echo $date; ?></td>
<td><?php echo $time; ?></td>
<td><?php echo $title; ?></td>
<td><?php echo $venue; ?></td>
<td><a href="<?php echo $admin; ?>upcoming-events/change/<?php echo $event_id; ?>/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link" title="Change event #<?php echo $event_id; ?> picture"><i class="fa fa-refresh" aria-hidden="true"></i> Change</a></td>
<td><a href="<?php echo $admin; ?>upcoming-events/edit/<?php echo $event_id; ?>/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link" title="Edit event #<?php echo $event_id; ?>"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a></td>
<td><a href="<?php echo $admin; ?>upcoming-events/view/<?php echo $event_id; ?>/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link" title="View message #<?php echo $event_id; ?>"><i class="fa fa-eye" aria-hidden="true"></i> View</a></td>
<td><input type="checkbox" name="del[<?php echo $d; ?>]" id="del<?php echo $d; ?>" class="delG" value="<?php echo $event_id; ?>"></td>
</tr>
<?php 
$d++;
}
}
?>
<tr><td colspan="9"><input class="sub-del" type="submit" value=" "><button type="button" class="btn del-btn gen-btn float-right"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete selected event(s)</button></td></tr>
</tbody>
</table>
</form>
<?php
echo ($last_page>1)?"<div class=\"page-nos\">" . $center_pages . "</div>":"";
}else{
echo "<div class='not-success'>No events found at the moment.</div>";
}

}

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
$date = sub_date($row["date"]);
$time = $row["time"];
$date_posted = full_date($row["date_posted"]);

$poster_name = in_table("name","admin_data","WHERE id = '{$user_id}'","name");
$poster_email = in_table("email","admin_data","WHERE id = '{$user_id}'","email");

$slide_array1 = glob("../images/upcoming-events-featured/{$event_id}_{$user_id}_event_featured_*.jpg");
$slide_array2 = glob("../images/upcoming-events-displayed/{$event_id}_{$user_id}_event_displayed_*.jpg");
$file_name = $slide_array1[0];
?>

<link rel="stylesheet" href="css/fotorama.css">
<script src="js/fotorama.js"></script>
<style>
<!--
div table thead tr th, div table tr th, div table tbody tr td, div table tr td{
text-align:left !important;
}
-->
</style>

<div class="reply-content-wrapper">

<div><a href="<?php echo $admin; ?>upcoming-events/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link"><i class="fa fa-arrow-left"></i> Back to upcoming events</a></div>

<div class="view-wrapper ">

<div class="view-header ">
<div class="header-img"><img src="images/<?php echo $file_name; ?>" ></div>
<div class="header-content">
<div class="view-title"><?php echo $title; ?></div>
<div class="view-title-details">Posted by: <?php echo "{$poster_name} ({$poster_email})"; ?></div>
</div>
</div>

<div class="view-content">


<div class="col-md-8">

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
<div class="col-md-4">
<h3>Description</h3>
<table class="table table-striped table-hover">
<tbody>
<tr><td style="width:90px;"><b>Venue</b></td><td><?php echo $venue; ?></td></tr>
<tr><td><b>Date</b></td><td><?php echo $date; ?></td></tr>
<tr><td><b>Time</b></td><td><?php echo $time; ?></td></tr>
<tr><td><b>Details</b></td><td><?php echo $details; ?></td></tr>
<tr><td><b>Posted on</b></td><td><?php echo $date_posted; ?></td></tr>
</tbody>
</table>
</div>


</div>

</div>
</div>

<?php
}else{
echo "<div class='not-success'>No events found at the moment.</div>";
}
}


//=======================Change Event Pictures==============================//
if(!empty($change)){
$result = $db->select("upcoming_events", "WHERE id='$change'", "*", "");

if(count_rows($result) == 1){
$row = fetch_data($result);
$event_id = $row["id"];
$user_id = $row["user_id"];

$file_name_aray = glob("../images/upcoming-events-featured/{$event_id}_{$user_id}_event_featured_*.jpg");
?>

<div><a href="<?php echo $admin; ?>upcoming-events/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link"><i class="fa fa-arrow-left"></i> Back to upcoming events</a></div>

<div class="page-title">Change Event #<?php echo $event_id; ?> Picture(s)</div>

<div class="col-md-12">
<p class="img-notice"><b>Format:</b> .jpg, .jpeg, .png, .gif. Not more than 20MB<br /> <b>Note:</b> The first image is your featured image which displays first as grid.</p>

<div class="add-result">
<?php
if(isset($file_name_aray) && !empty($file_name_aray) && count($file_name_aray) > 0){
foreach($file_name_aray as $val){
if(file_exists($val)){
$file_session_no_arr = explode("_",$val);
$file_session_no = $file_session_no_arr[4];
?>
<div>      

<form action="<?php echo $privates; ?>process-data/" class="general-form2 edit-form-<?php echo $file_session_no; ?>" name="my-event-default-<?php echo $file_session_no; ?>" id="result-<?php echo $file_session_no; ?>" lang="my-event-loading-<?php echo $file_session_no; ?>" title="edit" method="post" runat="server" autocomplete="off" enctype="multipart/form-data">  
<input type="hidden" name="edit_my_event_img2" value="1" />
<input type="hidden" name="event_user_id" value="<?php echo $user_id; ?>" />
<input type="hidden" name="event_id" value="<?php echo $event_id; ?>" />
<input type="hidden" name="session_event_img" value="<?php echo $file_session_no; ?>" />
<input type="hidden" name="picture_directory" value="upcoming" />

<div class="new-event-pic">
<div class="event-pic-img"> 
<div class="relative-div">
<div class="event-image-wrapper result-<?php echo $file_session_no; ?>"><img src="images/<?php echo $val; ?>" /></div>
<div class="fileupload fileupload-new" data-provides="fileupload">
<span class="btn btn-primary btn-file upload-padding">
<span class="fileupload-new">
<i class="fa fa-spinner fa-spin fa-3x fa-fw gen-spinner" aria-hidden="true" id="my-event-loading-<?php echo $file_session_no; ?>"></i>
<i class="fa fa-refresh" aria-hidden="true" id="my-event-default-<?php echo $file_session_no; ?>"></i> 
Change pic                          
</span>
<input type="file" name="edit_event_img" onchange="javascript: $('.edit-form-<?php echo $file_session_no; ?>').submit();">
</span><span class="fileupload-preview"></span>
</div></div>
</div>
<div class="event-pic-option"> 
<button type="button" class="btn btn-danger delete-event-img" onclick="javascript: delete_file('<?php echo $privates; ?>process-data/', 'del_event_file2', '<?php echo $val; ?>', 'delete-<?php echo $file_session_no; ?>', 'result-<?php echo $file_session_no; ?>');"><i class="fa fa-trash" aria-hidden="true"></i> Delete <i class="fa fa-spinner fa-spin fa-3x fa-fw gen-spinner" id="delete-<?php echo $file_session_no; ?>" aria-hidden="true"></i></button>
</div>
</div>
</form>
</div>
<?php
}
}
}
?>
</div>
</div>

<?php
}else{
echo "<div class='not-success'>No events found at the moment.</div>";
}
}


if((!empty($add) || !empty($edit)) && $error == 1){

$event_id = $title = $venue = $details = $date = $time = "";
if(!empty($edit)){
$result = $db->select("upcoming_events", "WHERE id='$edit'", "*", "");
if(count_rows($result) == 1){
$row = fetch_data($result);
$event_id = $row["id"];
$title = $row["title"];
$venue = $row["venue"];
$details = $row["details"];
$date = $row["date"];
$time = $row["time"];
}
}

$date = (empty($date))?date("Y-m-d"):$date;

$field_name = (!empty($edit))?"edit":"add";
$field_value = (!empty($edit))?$event_id:1;
$action_title = (!empty($edit))?"Edit":"Add New";
$img_title = (!empty($edit))?"Add More Picture(s)":"Add New Picture(s)*";
?>

<div><a href="<?php echo $admin; ?>upcoming-events/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link"><i class="fa fa-arrow-left"></i> Back to upcoming events</a></div>

<div class="page-title"><?php echo $action_title; ?> Event</div>

<div class="col-md-6">
<label for="" style="padding-top:20px;"><b><?php echo $img_title; ?></b></label>
<p class="img-notice"><b>Format:</b> .jpg, .jpeg, .png, .gif. Not more than 20MB<br /> <b>Note:</b> The first image is your featured image which displays first as grid.</p>

<div class="add-result">
<?php
if(isset($_SESSION["event_img"]) && !empty($_SESSION["event_img"])){
foreach($_SESSION["event_img"] as $val){
$file_name_aray = glob("../images/events-temp/{$id}_event_featured_{$val}_*.jpg");
$file_name = $file_name_aray[0];
?>
<div>      

<form action="<?php echo $privates; ?>process-data/" class="general-form2 edit-form-<?php echo $val; ?>" name="my-event-default-<?php echo $val; ?>" id="result-<?php echo $val; ?>" lang="my-event-loading-<?php echo $val; ?>" title="edit" method="post" runat="server" autocomplete="off" enctype="multipart/form-data">  
<input type="hidden" name="edit_my_event_img" value="1" />
<input type="hidden" name="session_event_img" value="<?php echo $val; ?>" />
<div class="new-event-pic">
<div class="event-pic-img"> 
<div class="relative-div">
<div class="event-image-wrapper result-<?php echo $val; ?>"><img src="images/<?php echo $file_name ?>" /></div>
<div class="fileupload fileupload-new" data-provides="fileupload">
<span class="btn btn-primary btn-file upload-padding">
<span class="fileupload-new">
<i class="fa fa-spinner fa-spin fa-3x fa-fw gen-spinner" aria-hidden="true" id="my-event-loading-<?php echo $val; ?>"></i>
<i class="fa fa-refresh" aria-hidden="true" id="my-event-default-<?php echo $val; ?>"></i> 
Change pic                          
</span>
<input type="file" name="edit_event_img" onchange="javascript: $('.edit-form-<?php echo $val; ?>').submit();">
</span><span class="fileupload-preview"></span>
</div></div>
</div>
<div class="event-pic-option"> 
<button type="button" class="btn btn-danger delete-event-img" onclick="javascript: delete_file('<?php echo $privates; ?>process-data/', 'del_event_file', '<?php echo $val; ?>', 'delete-<?php echo $val; ?>', 'result-<?php echo $val; ?>');"><i class="fa fa-trash" aria-hidden="true"></i> Delete <i class="fa fa-spinner fa-spin fa-3x fa-fw gen-spinner" id="delete-<?php echo $val; ?>" aria-hidden="true"></i></button>
</div>
</div>
</form>
</div>
<?php
}
}
?>
</div>

<form action="<?php echo $privates; ?>process-data/" class="general-form2 add-form" name="my-event-default" id="add-result" lang="my-event-loading" title="add" method="post" runat="server" autocomplete="off" enctype="multipart/form-data">  
<input type="hidden" name="my_event_img" value="1" />
<div class="new-event-pic">
<div class="event-pic-img"> 
<div class="relative-div">
<div class="event-image-wrapper">Add new picture</div>
<div class="fileupload fileupload-new" data-provides="fileupload">
<span class="btn btn-primary btn-file upload-padding">
<span class="fileupload-new">
<i class="fa fa-plus-circle" aria-hidden="true" id="my-event-default"></i> 
<i class="fa fa-spinner fa-spin fa-3x fa-fw gen-spinner my-event-loading" aria-hidden="true" id="my-event-loading"></i>
</span>
<input type="file" name="event_img" onchange="javascript: $('.add-form').submit();">
</span><span class="fileupload-preview"></span>
</div></div>
</div>
<div class="event-pic-option"> 
</div>
</div>
</form>
</div>

</div>
<div class="col-md-6">

<form action="<?php echo $admin; ?>upcoming-events/" class="general-form" id="form-div" method="post" runat="server" autocomplete="off" enctype="multipart/form-data" style="border:1px solid #eee;">
<input type="hidden" name="gh" value="1"> 
<input type="hidden" name="<?php echo $field_name; ?>" value="<?php echo $field_value; ?>"> 
<?php if(!empty($edit)){ ?>
<input type="hidden" name="pn" value="<?php echo $pn; ?>"> 
<?php
}
?>

<div class="col-sm-12">
<label for="title">Title</label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-file-text"></i></span>
<input type="text" name="title" id="title" class="form-control" placeholder="Title of the event" value="<?php check_inputted("title", $title); ?>" required>
</div>
</div>

<div class="col-sm-12">
<label for="venue">Venue</label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-map-marker"></i></span>
<input type="text" name="venue" id="venue" class="form-control" placeholder="Type in the venue" value="<?php check_inputted("venue", $venue); ?>" required>
</div>
</div>

<div class="col-sm-12">
<label for="date">Date <b>(Format: YYYY-MM-DD)</b></label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
<input type="text" name="date" id="date" class="form-control gen-date" placeholder="Type in the date" onclick="javascript: $(this).blur();" value="<?php check_inputted("date", $date); ?>" required>
</div>
</div>

<div class="col-sm-12">
<label for="time">Time</label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
<input type="text" name="time" id="time" class="form-control" placeholder="Type in the time" value="<?php check_inputted("time", $time); ?>" required>
</div>
</div>

<div class="col-sm-12">
<label for="details">Details</label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-file-text"></i></span>
<textarea name="details" id="details" class="form-control" placeholder="Type in the details" required><?php check_inputted("details", $details); ?></textarea>
</div>
</div>
                     
<div class="submit-div col-sm-12">
<button class="btn gen-btn float-right" name="update"><i class="fa fa-upload"></i> Save</button>
</div>

</form>
</div>
<?php
}
?>

<script>
<!--
var conf_text = "event";
//-->
</script>

<script src="js/general-form.js"></script>

<?php  if(!isset($_REQUEST["gh"])){?>

</div>
</div>

</div>

<?php require_once("../includes/portal-footer.php"); } ?>