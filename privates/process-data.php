<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");
ini_set('session.gc_maxlifetime', 86400);
session_start();

require_once("../classes/db-class.php");
require_once("../includes/functions.php");
require_once("../includes/resize-image.php");

$name = tp_input("name");
$email = tp_input("email");
$newsletter = tp_input("newsletter");

$parameter = tp_input("parameter");
$parameter_value = tp_input("parameter_value");

$my_event_img = tp_input("my_event_img");
$edit_my_event_img = tp_input("edit_my_event_img");
$edit_my_event_img2 = tp_input("edit_my_event_img2");
$session_event_img = tp_input("session_event_img");

$event_user_id = tp_input("event_user_id");
$event_id = tp_input("event_id"); 
$picture_directory = tp_input("picture_directory");

///////////////Newsletter///////////////////////
if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($newsletter) && !empty($name) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)){

$result = $db->select("newsletter", "Where email = '{$email}'", "*", "");

if(count_rows($result) < 1){

$data_array = array(
"name" => "'$name'",
"email" => "'$email'"
);

$act = $db->insert($data_array, "newsletter");

if($act){

$to = "{$email}";
$subject = "Newsletter Subscription";
$message = "<p>Thank you for signing up for subscribing for our newsletters.</p>
<p>We will keep you updated as soon as possible.</p>";
$message = message_template();
$headers = "{$gen_name} <no-reply@{$domain}>";
send_mail();

echo "<div class='success'>Newsletter subscription was successful.</div>";
}else{
echo "<div class='not-success'>Error occured.</div>";
}
}else{
echo "<div class='not-success'>Not Successful. Email already exists.</div>";
}

}

if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($newsletter) && (empty($name) || empty($email))){
echo "<div class='not-success'>Not Successful. All fields are required.</div>";
}else if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($newsletter) && !empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)){
echo "<div class='not-success'>Not Successful. Invalid email format.</div>";
}
///////////////////////////////////////////

////////////// Upload event image //////////////////////////////
if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($_FILES["event_img"]["tmp_name"]) && !empty($my_event_img)){ 

$file_name = $_FILES["event_img"]["name"]; 
$file_temp_name = $_FILES["event_img"]["tmp_name"];
$info   = getimagesize($file_temp_name);
$file_size = $_FILES["event_img"]["size"];
$file_error_message = $_FILES["event_img"]["error"];
$file_name_2_array = explode(".", $file_name);
$file_extension = end($file_name_2_array);

if(!isset($_SESSION["event_img"]) || empty($_SESSION["event_img"])){
foreach (glob("../images/events-temp/{$id}_event_*.jpg") as $filename) {
if(file_exists($filename)){
unlink($filename);
}
}	
}

if (!$file_temp_name) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Please browse for a file before clicking the upload button.</div>";
    exit();
} 
else if($file_size > 20971520) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your file was larger than 20 Megabytes in size.</div>";
    unlink($file_temp_name);
    exit();
}
else if (!preg_match("/.(gif|GIF|jpg|JPG|png|PNG|jpeg|JPEG)$/i", $file_name) ) {
     echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your image was not .gif, .jpg, .jpeg, or .png.</div>";
     unlink($file_temp_name);
     exit();
}
else if ($file_error_message == 1) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: An error occured while processing the file. Try again.</div>";
    exit();
}
else if ($info[2] != 1 && $info[2] != 2 && $info[2] != 3) {
     echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your image was not .gif, .jpg, .jpeg, or .png.</div>";
     exit();
}

$file_name = "1_{$id}_event_displayed_{$ticket_id}_{$rand}.{$file_extension}";
$move_file = move_uploaded_file($file_temp_name, "../images/events-temp/{$file_name}");
if ($move_file != true) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: File not uploaded. Try again.</div>";
    unlink($file_temp_name);
    exit();
}

$target_file = "../images/events-temp/{$file_name}";
$resized_file = "../images/events-temp/{$id}_event_displayed_{$ticket_id}_{$rand}.jpg";
image_resize($target_file, $resized_file, $file_extension, "650", "500");

$resized_file = "../images/events-temp/{$id}_event_featured_{$ticket_id}_{$rand}.jpg";
image_resize($target_file, $resized_file, $file_extension, "350", "350");

unlink($target_file);

$_SESSION["event_img"][$ticket_id] = $ticket_id;
?>
<div>
<form action="<?php echo $privates; ?>process-data/" class="general-form2-<?php echo $ticket_id . $rand; ?> edit-form-<?php echo $ticket_id; ?>" name="my-event-default-<?php echo $ticket_id; ?>" id="result-<?php echo $ticket_id; ?>" lang="my-event-loading-<?php echo $ticket_id; ?>" title="edit" method="post" runat="server" autocomplete="off" enctype="multipart/form-data">  
<input type="hidden" name="edit_my_event_img" value="1" />
<input type="hidden" name="session_event_img" value="<?php echo $ticket_id; ?>" />
<div class="new-event-pic">
<div class="event-pic-img"> 
<div class="relative-div">
<div class="event-image-wrapper result-<?php echo $ticket_id; ?>"><img src="images/<?php echo $resized_file; ?>" /></div>
<div class="fileupload fileupload-new" data-provides="fileupload">
<span class="btn btn-primary btn-file upload-padding">
<span class="fileupload-new">
<i class="fa fa-refresh" aria-hidden="true" id="my-event-default-<?php echo $ticket_id; ?>"></i> 
<i class="fa fa-spinner fa-spin fa-3x fa-fw gen-spinner" aria-hidden="true" id="my-event-loading-<?php echo $ticket_id; ?>"></i>
Change pic
</span>
<input type="file" name="edit_event_img" onchange="javascript: $('.edit-form-<?php echo $ticket_id; ?>').submit();">
</span><span class="fileupload-preview"></span>
</div></div>
</div>
<div class="event-pic-option"> 
<button type="button" class="btn btn-danger delete-event-img" onclick="javascript: delete_file('<?php echo $privates; ?>process-data/', 'del_event_file', '<?php echo $ticket_id; ?>', 'delete-<?php echo $ticket_id; ?>', 'result-<?php echo $ticket_id; ?>');"><i class="fa fa-trash" aria-hidden="true"></i> Delete <i class="fa fa-spinner fa-spin fa-3x fa-fw gen-spinner" id="delete-<?php echo $ticket_id; ?>" aria-hidden="true"></i></button>
</div>
</div>
</form>
<script>
<!--
$("body").find( ".general-form2-<?php echo $ticket_id . $rand; ?>" ).on( "submit", function(e) {
e.preventDefault();  
var formdata = new FormData(this);
var page_url = $(this).attr("action");
var page_result = $(this).attr("id");
var this_name = $(this).attr("name");
var this_lang = $(this).attr("lang");

document.getElementById(this_name).style.display = "none";
document.getElementById(this_lang).style.display = "inline-block";
$.ajax({
url: page_url,
type: "POST",
data: formdata,
mimeTypes:"multipart/form-data",
contentType: false,
cache: false,
processData: false,
success: function(data){
document.getElementById(this_lang).style.display = "none";
document.getElementById(this_name).style.display = "inline-block";

$("." + page_result).html(data);

},error: function(){
alert("Error occured!");
document.getElementById(this_lang).style.display = "none";
document.getElementById(this_name).style.display = "inline-block";
}
});

});
//-->
</script>
</div>
<?php
}
//////////////////////////////////////////


////////////// Change event image //////////////////////////////
if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($_FILES["edit_event_img"]["tmp_name"]) && !empty($edit_my_event_img)){ 

$file_name = $_FILES["edit_event_img"]["name"]; 
$file_temp_name = $_FILES["edit_event_img"]["tmp_name"];
$info   = getimagesize($file_temp_name);
$file_size = $_FILES["edit_event_img"]["size"];
$file_error_message = $_FILES["edit_event_img"]["error"];
$file_name_2_array = explode(".", $file_name);
$file_extension = end($file_name_2_array);

if (!$file_temp_name) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Please browse for a file before clicking the upload button.</div>";
    exit();
} 
else if($file_size > 20971520) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your file was larger than 20 Megabytes in size.</div>";
    unlink($file_temp_name);
    exit();
}
else if (!preg_match("/.(gif|GIF|jpg|JPG|png|PNG|jpeg|JPEG)$/i", $file_name) ) {
     echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your image was not .gif, .jpg, .jpeg, or .png.</div>";
     unlink($file_temp_name);
     exit();
}
else if ($file_error_message == 1) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: An error occured while processing the file. Try again.</div>";
    exit();
}
else if ($info[2] != 1 && $info[2] != 2 && $info[2] != 3) {
     echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your image was not .gif, .jpg, .jpeg, or .png.</div>";
     exit();
}

if(isset($_SESSION["event_img"][$session_event_img]) && !empty($_SESSION["event_img"][$session_event_img])){
foreach (glob("../images/events-temp/{$id}_event_*_{$session_event_img}_*.jpg") as $filename) {
if(file_exists($filename)){
unlink($filename);
}
}	
}

$file_name = "1_{$id}_event_displayed_{$session_event_img}_{$rand}.{$file_extension}";
$move_file = move_uploaded_file($file_temp_name, "../images/events-temp/{$file_name}");
if ($move_file != true) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: File not uploaded. Try again.</div>";
    unlink($file_temp_name);
    exit();
}

$target_file = "../images/events-temp/{$file_name}";
$resized_file = "../images/events-temp/{$id}_event_displayed_{$session_event_img}_{$rand}.jpg";
image_resize($target_file, $resized_file, $file_extension, "650", "500");

$resized_file = "../images/events-temp/{$id}_event_featured_{$session_event_img}_{$rand}.jpg";
image_resize($target_file, $resized_file, $file_extension, "350", "350");

unlink($target_file);

?>
<img src="images/<?php echo $resized_file; ?>" />
<?php
}
//////////////////////////////////////////

////////////// Update Change event pictures //////////////////////////////
if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($_FILES["edit_event_img"]["tmp_name"]) && !empty($edit_my_event_img2) && !empty($event_user_id) && !empty($event_id)){ 

$file_name = $_FILES["edit_event_img"]["name"]; 
$file_temp_name = $_FILES["edit_event_img"]["tmp_name"];
$info   = getimagesize($file_temp_name);
$file_size = $_FILES["edit_event_img"]["size"];
$file_error_message = $_FILES["edit_event_img"]["error"];
$file_name_2_array = explode(".", $file_name);
$file_extension = end($file_name_2_array);

if (!$file_temp_name) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Please browse for a file before clicking the upload button.</div>";
    exit();
} 
else if($file_size > 20971520) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your file was larger than 20 Megabytes in size.</div>";
    unlink($file_temp_name);
    exit();
}
else if (!preg_match("/.(gif|GIF|jpg|JPG|png|PNG|jpeg|JPEG)$/i", $file_name) ) {
     echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your image was not .gif, .jpg, .jpeg, or .png.</div>";
     unlink($file_temp_name);
     exit();
}
else if ($file_error_message == 1) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: An error occured while processing the file. Try again.</div>";
    exit();
}
else if ($info[2] != 1 && $info[2] != 2 && $info[2] != 3) {
     echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: Your image was not .gif, .jpg, .jpeg, or .png.</div>";
     exit();
}

foreach (glob("../images/{$picture_directory}-events-featured/{$event_id}_{$event_user_id}_event_featured_{$session_event_img}_*.jpg") as $filename) {
if(file_exists($filename)){
unlink($filename);
}
}
foreach (glob("../images/{$picture_directory}-events-displayed/{$event_id}_{$event_user_id}_event_displayed_{$session_event_img}_*.jpg") as $filename) {
if(file_exists($filename)){
unlink($filename);
}
}

$file_name = "1_{$event_id}_{$event_user_id}_event_displayed_{$session_event_img}.{$file_extension}";
$move_file = move_uploaded_file($file_temp_name, "../images/{$picture_directory}-events-displayed/{$file_name}");
if ($move_file != true) {
    echo "<div class='alert alert-danger alert-dismissable fade in'><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> ERROR: File not uploaded. Try again.</div>";
    unlink($file_temp_name);
    exit();
}

$target_file = "../images/{$picture_directory}-events-displayed/{$file_name}";
$resized_file = "../images/{$picture_directory}-events-displayed/{$event_id}_{$event_user_id}_event_displayed_{$session_event_img}_{$rand}.jpg";
image_resize($target_file, $resized_file, $file_extension, "650", "500");

$resized_file = "../images/{$picture_directory}-events-featured/{$event_id}_{$event_user_id}_event_featured_{$session_event_img}_{$rand}.jpg";
image_resize($target_file, $resized_file, $file_extension, "350", "350");

unlink($target_file);

?>
<img src="images/<?php echo $resized_file; ?>" />
<?php
}
//////////////////////////////////////////

// Delete Event File
if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($parameter) && !empty($parameter_value) && $parameter == "del_event_file"){

foreach (glob("../images/events-temp/{$id}_event_*_{$parameter_value}_*.jpg") as $filename) {
if(file_exists($filename)){
unlink($filename);
}
}

$_SESSION["event_img"][$parameter_value] = NULL;
unset($_SESSION["event_img"][$parameter_value]);

echo 1;
}
///////////////////////////////

// Delete Changed Event File
if($_SERVER['REQUEST_METHOD'] == "POST" && !empty($parameter) && !empty($parameter_value) && $parameter == "del_event_file2"){

$file_dir_array = explode("/",$parameter_value);
$event_dir_array = explode("-",$file_dir_array[2]);
$event_dir = $event_dir_array[0];
$file_name = end($file_dir_array);
$file_name_array = explode("_",$file_name);
$event_id = $file_name_array[0];
$event_user_id = $file_name_array[1];
$event_session_no = $file_name_array[4];

foreach (glob("../images/{$event_dir}-events-featured/{$event_id}_{$event_user_id}_event_featured_{$event_session_no}_*.jpg") as $val) {
if(file_exists($val)){
unlink($val);
}
}
foreach (glob("../images/{$event_dir}-events-displayed/{$event_id}_{$event_user_id}_event_displayed_{$event_session_no}_*.jpg") as $val) {
if(file_exists($val)){
unlink($val);
}
}

echo 1;
}
///////////////////////////////

?>