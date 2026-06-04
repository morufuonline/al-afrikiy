<?php
// Date in the past
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-cache");
header("Pragma: no-cache");

ini_set('session.gc_maxlifetime', 86400);
session_start();

require_once("classes/db-class.php");
require_once("includes/functions.php");

require_once("includes/mobile-detect.php");
$detect = new Mobile_Detect;

function detectCurrUserBrowser($a,$b,$c){
$msie = stripos($_SERVER["HTTP_USER_AGENT"], "msie") ? true : false;
if($msie){
$msiePosition = stripos($_SERVER["HTTP_USER_AGENT"], "msie");
$msiePositionNew = $msiePosition+5;
$versionNumber = substr($_SERVER["HTTP_USER_AGENT"],$msiePositionNew,1);
if($versionNumber <= $c){
echo $a;
}
else{
echo $b;
}
}
else{
echo $b;
}
}
?>

<!DOCTYPE html>
<html lang="en-US" dir="ltr">
<head>
<base href="<?php directory(); ?>" target="_top">
<meta charset="UTF-8" />
<meta name="description" content="<?php echo $full_gen_name; ?>"/>
<meta name="robots" content="noodp"/>
<meta name="keywords" content="<?php echo $full_gen_name; ?>"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
<meta name="apple-mobile-web-app-capable" content="yes">
<title>Home - <?php echo $full_gen_name; ?></title>

<meta property="og:url" content="<?php directory(); ?>" /> 
<meta property="og:type" content="article" />
<meta property="og:title" content="<?php echo $full_gen_name; ?>" /> 
<meta property="og:description" content="<?php echo $full_gen_name; ?>" /> 
<meta property="og:image" content="<?php directory(); ?>images/al-afrikiy-islamic-television-logo.jpg" />
<meta property="og:image:type" content="image/jpg" />
<meta property="og:image:width" content="210" />
<meta property="og:image:height" content="210" />

<link rel="shortcut icon" href="images/favicon.png"/>
<link type="text/css" rel="stylesheet" href="css/bootstrap.css" />
<link type="text/css" rel="stylesheet" href="css/font-awesome.css" />
<link type="text/css" rel="stylesheet" href="css/style.css" />
<link type="text/css" rel="stylesheet" href="css/owl.carousel.css" />
<script src="js/jquery.js" type="text/javascript"></script>
<script src="js/bootstrap.min.js" type="text/javascript"></script>
<script src="js/SmoothScroll.min.js"></script>
<script src="js/jarallax.js"></script>
<script src="js/jquery.jcarousellite.js"></script>
<script src="js/owl.carousel.js"></script>
<script>
<!--
var img1 = new Image();
img1.src = "images/home_bg.jpg";
//-->
</script>

</head>
<?php detectCurrUserBrowser('<table width="100%"><tr><td>','',7); ?>
<body>

<?php if(isset($_SESSION["admin_login"])){  ?>
<div class="header-wrapper header-wrapper1" id="bodyDiv">
<div class="header header1">
<a onClick="javascript:my_confirm('Logout Confirmation','Are you sure you want to log out?','<?php echo $directory . $admin; ?>index/logout/1/');"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</a>
<a href="<?php echo $admin; ?>profile/"><i class="fa fa-user" aria-hidden="true"></i> My Profile</a>
</div>
</div>
<?php } ?>

<div class="header-wrapper header-wrapper2">
<div class="header header2">
<a href="<?php directory(); ?>"><img src="images/al-afrikiy-islamic-television-logo.jpg" class="home-logo"></a>

<button class="collapse"><span></span><span></span><span></span></button>
<ul>
<li><a href="<?php echo $privates; ?>our-company/"><i class="fa fa-university" aria-hidden="true"></i> Our Company</a></li>
<li><a href="<?php echo $privates; ?>programme-schedule/"><i class="fa fa-clock-o" aria-hidden="true"></i> Programme Schedule</a></li>
<li><a href="<?php echo $privates; ?>events-gallery/"><i class="fa fa-calendar" aria-hidden="true"></i> Events Gallery</a></li>
<li><a href="<?php echo $privates; ?>our-services/"><i class="fa fa-cog" aria-hidden="true"></i> Our Services</a></li>
<li><a href="<?php echo $privates; ?>contact-us/"><i class="fa fa-phone" aria-hidden="true"></i> Contact Us</a></li>
</ul>
</div>
</div>

<div>
<div class="header-wrapper header-wrapper3 <?php echo det_browser("jarallax"); ?>" style="background:url(images/home-banner.jpg); <?php echo det_browser("-webkit-background-size: cover; -moz-background-size: cover; -o-background-size: cover; background-size: cover;"); ?>">
<div class="header header3">

<div class="col-md-8">
</div>
<div class="col-md-4">

<div class="general-result"></div>

<div class="subscribe">
<form  action="<?php directory(); ?>privates/process-data/" class="newsletter" method="post" runat="server" autocomplete="off" enctype="multipart/form-data">

<input type="hidden" name="newsletter" value="1">
<div class="subscription-details">Get free updates on islamic events</div>

<div class="form-group input-group">
<span class="input-group-addon"><i class="fa"><label for="name">Name</label></i></span>
<input type="text" name="name" id="name" class="form-control" value="" placeholder="Your name" required>
</div>

<div class="form-group input-group">
<span class="input-group-addon"><i class="fa"><label for="email">Email</label></i></span>
<input type="text" name="email" id="email" class="form-control" value="" placeholder="Your email" required>
</div>
<div style="text-align:right">
<button  name="subscribe" id="subscribe"><i class="fa fa-send" aria-hidden="true"></i> Subscribe</button>
</div>	
</form>
</div>

</div>

</div>
</div>
</div>


<div class="home-body-wrapper"> 
<div class="container"> 

<div class="col-md-8">
<div class="body-header">Welcome to <span>Al-Afrikiy Islamic Television</span></div>

<p>Raymond Aaron, the nation’s number #1 success and investment coach, has committed his life to teaching people just like you how to utilize his powerful goal setting strategies and life management tools to dramatically change your life for the better.</p>

<p>Plus, using his own innovative techniques developed over the last two decades, he shows you how to step-by-step take conscious control of your world so you can "Double Your Income Doing What You Love To Do."</p>

<div><a href="<?php echo $privates; ?>our-company/" class="float-right gen-btn">Read more...</a></div>


<div class="body-header" style="margin-top:10px;">Past <span>Events</span></div>

<?php 
$result = $db->select("past_events", "", "*", "ORDER BY date DESC LIMIT 4");
if(count_rows($result) > 0){
?>
<div class="past-events-wrapper">
<?php
$c = 0;
while($row = fetch_data($result)){
$c++;
$event_id = $row["id"];
$user_id = $row["user_id"];
$title = $row["title"];
$event_date = sub_date($row["date"]);
$file_array1 = glob("images/past-events-featured/{$event_id}_{$user_id}_event_featured_*.jpg");
$file_array2 = ($file_array1)?$file_array1:glob("../images/past-events-featured/{$event_id}_{$user_id}_event_featured_*.jpg");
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
<div class="past-events-inner <?php echo det_browser("fly"); ?>">
<div class="event-img"><a href="<?php echo $privates; ?>past-event-details/view/<?php echo $event_id; ?>/pn/1/"><img src="<?php echo $file_name; ?>" /></a></div>
<div class="event-title"><a href="<?php echo $privates; ?>past-event-details/view/<?php echo $event_id; ?>/pn/1/"><?php echo "{$title} on {$event_date}"; ?></a></div>
</div>
<?php
}
?>
</div>
<?php
}else{
echo "<div class=\"not-success\">Coming soon...</div>";
}
?>

</div>
<div class="col-md-4">

<?php require_once("includes/side-notice.php"); ?>

</div>

<div class="col-md-12">
<?php 
$result = $db->select("events_videos", "", "*", "ORDER BY id DESC");
if(count_rows($result) > 0){
?>
<div class="body-header" style="margin-top:10px;">Event <span>Video</span></div>
<?php
$row = fetch_data($result);
$title = $row["title"];
$link = $row["link"];
?>
<div><?php echo $title; ?></div>
<div>
<iframe src="<?php echo $link; ?>" frameborder="0" style="border:0px; height:400px;width:100%;" allowfullscreen></iframe>
</div>
<div style="padding-top:10px;"><a href="<?php echo $privates; ?>events-videos/" class="float-right gen-btn">View more videos <i class="fa fa-arrow-right"></i></a></div>
<?php
}
?>
</div>

</div>
</div>

<?php require_once("includes/footer.php"); ?>