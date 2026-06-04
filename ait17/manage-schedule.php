<?php if(!isset($_REQUEST["gh"])){ include_once("../includes/admin-header.php"); 
}else{ 
include_once("../includes/gen-header.php");
} ?>

<?php
$edit = nr_input("edit");
$add = nr_input("add");
$pn = nr_input("pn");

$title = tp_input("title");
$date = tp_input("date");
$time = tp_input("time");

////////////// Add or Update Schedule //////////////////////////////
if($_SERVER['REQUEST_METHOD'] == "POST" && (!empty($add) || !empty($edit)) && !empty($title) && !empty($date) && date_valid($date) && !empty($time)){

$data_array = array(
"title" => $title,
"date" => $date,
"time" => $time,
"date_time" => $date_time
);

if(!empty($add)){
$act = $db->insert2($data_array, "programme_schedule");
}else if(!empty($edit)){
$act = $db->update($data_array, "programme_schedule", "id = '$edit'");
}

if($act){

$error = 0;

echo "<div class='success'>Schedule successfully saved.</div>";
}else{
echo "<div class='not-success'>Error occured.</div>";
}

}

if($_SERVER['REQUEST_METHOD'] == "POST" && (!empty($add) || !empty($edit)) && (empty($title) || empty($date) || empty($time))){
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
$act = $db->delete("programme_schedule", "id = '$c'");	
$i++;			
}else{
continue;
}
}

if($act){
echo "<div class='success'>{$i} schedule(s) successfully deleted.</div>";
}else{
echo "<div class='not-success'>Error. Unable to delete schedule(s).</div>";
}

}else{
echo "<div class='not-success'>Atleast one schedule must be selected.</div>";
}
}

////////////////////////////////////////////////////******************************//////////////

$result = $db->select("programme_schedule", "", "*", "ORDER BY id DESC");

$per_view = 20;
$page_link = "{$admin}manage-schedule/pn/";
$link_suffix = "/";
$style_class = "general-link";
page_numbers();
?>

<?php
if((empty($edit)||(!empty($edit)&&$error==0)) && (empty($add)||(!empty($add)&&$error==0)) ){
?>

<div class="page-title">Programme Schedule <a href="<?php echo $admin; ?>manage-schedule/add/1/" class="btn gen-btn general-link float-right">New Schedule</a></div>

<?php
$c = 0;
$d = 0;
if(count_rows($result) > 0){
?>
<form action="<?php echo $admin; ?>manage-schedule/" class="general-form" id="form-div" method="post" runat="server" autocomplete="off" enctype="multipart/form-data" style="overflow-x:auto;">
<input type="hidden" name="pn" value="<?php echo $pn; ?>"> 
<input type="hidden" name="gh" value="1"> 
<input type="hidden" name="delete" value="1"> 
<table class="table table-striped table-hover">
<thead>
<tr class="gen-title">
<th>Date</th>
<th>Time</th>
<th>Title</th>
<th>Action</th>
<th style="width:30px;"><input type="checkbox" name="sel_all" id="delG" class="sel-group" value=""></th>
</tr>
</thead>
<tbody>
<?php
while($row = fetch_data($result)){
$c++;
if($c>$sub1*$per_view && $c<=$pn*$per_view){
$schedule_id = $row["id"];
$title = $row["title"];
$date = min_sub_date($row["date"]);
$time = $row["time"];
?>
<tr>
<td><?php echo $date; ?></td>
<td><?php echo $time; ?></td>
<td><?php echo $title; ?></td>
<td><a href="<?php echo $admin; ?>manage-schedule/edit/<?php echo $schedule_id; ?>/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link" title="Edit schedule #<?php echo $schedule_id; ?>"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a></td>
<td><input type="checkbox" name="del[<?php echo $d; ?>]" id="del<?php echo $d; ?>" class="delG" value="<?php echo $schedule_id; ?>"></td>
</tr>
<?php 
$d++;
}
}
?>
<tr><td colspan="5"><input class="sub-del" type="submit" value=" "><button type="button" class="btn del-btn gen-btn float-right"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete selected schedule(s)</button></td></tr>
</tbody>
</table>
</form>
<?php
echo ($last_page>1)?"<div class=\"page-nos\">" . $center_pages . "</div>":"";
}else{
echo "<div class='not-success'>No schedules found at the moment.</div>";
}

}

if((!empty($add) || !empty($edit)) && $error == 1){

$id = $title = $date = $time = "";
if(!empty($edit)){
$result = $db->select("programme_schedule", "WHERE id='$edit'", "*", "");
if(count_rows($result) == 1){
$row = fetch_data($result);
$id = $row["id"];
$title = $row["title"];
$date = $row["date"];
$time = $row["time"];
}
}

$date = (empty($date))?date("Y-m-d"):$date;

$field_name = (!empty($edit))?"edit":"add";
$field_value = (!empty($edit))?$id:1;
$action_title = (!empty($edit))?"Edit":"Add New";
?>

<div><a href="<?php echo $admin; ?>manage-schedule/pn/<?php echo $pn; ?>/" class="btn gen-btn general-link"><i class="fa fa-arrow-left"></i> Back to programme schedule</a></div>

<div class="page-title"><?php echo $action_title; ?> Schedule</div>

<form action="<?php echo $admin; ?>manage-schedule/" class="general-form" id="form-div" method="post" runat="server" autocomplete="off" enctype="multipart/form-data" style="border:1px solid #eee;">
<input type="hidden" name="gh" value="1"> 
<input type="hidden" name="<?php echo $field_name; ?>" value="<?php echo $field_value; ?>"> 
<?php if(!empty($edit)){ ?>
<input type="hidden" name="pn" value="<?php echo $pn; ?>"> 
<?php
}
?>

<div class="col-sm-6">
<label for="title">Title</label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-file-text"></i></span>
<input type="text" name="title" id="title" class="form-control" placeholder="Title of the schedule" value="<?php check_inputted("title", $title); ?>" required>
</div>
</div>

<div class="col-sm-6">
<label for="date">Date <b>(Format: YYYY-MM-DD)</b></label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
<input type="text" name="date" id="date" class="form-control gen-date" placeholder="Type in the date" onclick="javascript: $(this).blur();" value="<?php check_inputted("date", $date); ?>" required>
</div>
</div>

<div class="col-sm-6">
<label for="time">Time</label>
<div class="form-group input-group">
<span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
<input type="text" name="time" id="time" class="form-control" placeholder="Type in the time" value="<?php check_inputted("time", $time); ?>" required>
</div>
</div>
                     
<div class="submit-div col-sm-6">
<button class="btn gen-btn float-right" name="update"><i class="fa fa-upload"></i> Save</button>
</div>

</form>
<?php
}
?>

<script>
<!--
var conf_text = "schedule";
//-->
</script>

<script src="js/general-form.js"></script>

<?php  if(!isset($_REQUEST["gh"])){?>

</div>
</div>

</div>

<?php require_once("../includes/portal-footer.php"); } ?>