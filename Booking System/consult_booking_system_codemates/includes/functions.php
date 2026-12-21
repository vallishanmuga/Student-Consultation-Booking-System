<?php
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function go($p){header("Location: $p");exit;}
function me(){return $_SESSION['user']??[];}
function login_required(){if(!me())go('index.php');}
function role_required($r){login_required();if(me()['role']!==$r){http_response_code(403);exit('Access denied');}}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function check_csrf(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){exit('Invalid form token');}}
function flash($s){$_SESSION['flash']=$s;}
function message(){if(isset($_SESSION['flash'])){echo '<div class="alert">'.e($_SESSION['flash']).'</div>';unset($_SESSION['flash']);}}
function notice($db,$uid,$bid,$type,$msg){$q=$db->prepare("INSERT INTO notifications(user_id,booking_id,type,message) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE message=VALUES(message)");$q->execute([$uid,$bid,$type,$msg]);}
function reminders($db){
 $q=$db->query("SELECT b.id,b.student_id,s.slot_date,s.start_time,s.consultation_type FROM bookings b JOIN consultation_slots s ON s.id=b.slot_id WHERE b.status='Approved' AND TIMESTAMP(s.slot_date,s.start_time) BETWEEN NOW() AND DATE_ADD(NOW(),INTERVAL 24 HOUR)");
 foreach($q as $r)notice($db,$r['student_id'],$r['id'],'Reminder',"Reminder: ".$r['consultation_type']." consultation on ".$r['slot_date']." at ".substr($r['start_time'],0,5).".");
}
function header_html($title){
 echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | UniConnect</title><link rel="stylesheet" href="assets/style.css"></head><body><header><a href="index.php"><b>UniConnect</b><small>Student Consultation Booking System</small></a>';
 if(me())echo '<span>'.e(me()['name']).' · '.e(me()['role']).' &nbsp; <a href="index.php?action=logout">Log out</a></span>';
 echo '</header>';
 if(me()){echo '<nav><a href="index.php">Dashboard</a> ';if(me()['role']==='Student')echo '<a href="index.php?action=slots">Book Consultation</a> <a href="index.php?action=bookings">My Bookings</a> <a href="index.php?action=calendar">Calendar</a> ';else echo '<a href="index.php?action=requests">Booking Requests</a> <a href="index.php?action=slots_manage">Manage Slots</a> <a href="index.php?action=upcoming">My Consultations</a> ';echo '<a href="index.php?action=notifications">Notifications</a></nav>';}
 echo '<main>';message();
}
function footer_html(){echo '</main><footer>UniConnect · Student Consultation Booking System</footer></body></html>';}

function table_rows($rows,$role){$s='<table><tr><th>'.($role==='Student'?'Lecturer':'Student').'</th><th>Date</th><th>Time</th><th>Type</th><th>Status</th></tr>';foreach($rows as $r)$s.='<tr><td>'.e($r['other_name']).'</td><td>'.e($r['slot_date']).'</td><td>'.e(substr($r['start_time'],0,5)).'–'.e(substr($r['end_time'],0,5)).'</td><td>'.e($r['consultation_type']).'</td><td>'.e($r['status']).'</td></tr>';return $s.'</table>';}

function booking_table($rows,$who){$s='<table><tr><th>Lecturer</th><th>Date / Time</th><th>Type / Details</th><th>Status</th><th>Action</th></tr>';foreach($rows as $r){$s.='<tr><td>'.e($r['lecturer']).'</td><td>'.e($r['slot_date']).'<br>'.e(substr($r['start_time'],0,5)).'–'.e(substr($r['end_time'],0,5)).'</td><td>'.e($r['consultation_type']).'<br>'.($r['consultation_type']==='Online'&&$r['meeting_link']?'<a href="'.e($r['meeting_link']).'" target="_blank">Meeting link</a>':e($r['location'])).'</td><td>'.e($r['status']).'</td><td>';if(in_array($r['status'],['Pending','Approved'])&&strtotime($r['slot_date'].' '.$r['start_time'])>time())$s.='<form method="post"><input type="hidden" name="csrf" value="'.e(csrf()).'"><input type="hidden" name="id" value="'.$r['id'].'"><button class="red">Cancel</button></form>';else $s.='—';$s.='</td></tr>';}return $s.'</table>';}

function slot_table($rows){$s='<table><tr><th>Date / Time</th><th>Type</th><th>Status</th><th></th></tr>';foreach($rows as $r)$s.='<tr><td>'.e($r['slot_date']).'<br>'.e(substr($r['start_time'],0,5)).'–'.e(substr($r['end_time'],0,5)).'</td><td>'.e($r['consultation_type']).'</td><td>'.($r['reserved']?'Reserved':'Available').'</td><td><form method="post"><input type="hidden" name="csrf" value="'.e(csrf()).'"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="'.$r['id'].'"><button class="red">Delete</button></form></td></tr>';return $s.'</table>';}

function request_table($rows){$s='<table><tr><th>Student</th><th>Appointment</th><th>Reason</th><th>Status / Action</th></tr>';foreach($rows as $r){$s.='<tr><td>'.e($r['student']).'<br>'.e($r['matric_number']).'</td><td>'.e($r['slot_date']).'<br>'.e(substr($r['start_time'],0,5)).'–'.e(substr($r['end_time'],0,5)).'<br>'.e($r['consultation_type']).'</td><td>'.e($r['remarks']).'</td><td>'.e($r['status']);if($r['status']==='Pending')$s.='<form method="post"><input type="hidden" name="csrf" value="'.e(csrf()).'"><input type="hidden" name="id" value="'.$r['id'].'"><button name="decision" value="approve">Approve</button> <button class="red" name="decision" value="reject">Reject</button></form>';$s.='</td></tr>';}return $s.'</table>';}

