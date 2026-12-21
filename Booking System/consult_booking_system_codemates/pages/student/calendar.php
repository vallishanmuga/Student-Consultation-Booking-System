<?php
// Calendar page. Uses authenticated context from index.php.
if($a==='calendar'&&$role==='Student'){
 $m=$_GET['month']??date('Y-m');if(!preg_match('/^\d{4}-\d{2}$/',$m))$m=date('Y-m');$q=$pdo->prepare("SELECT s.slot_date,s.start_time,u.name lecturer FROM bookings b JOIN consultation_slots s ON s.id=b.slot_id JOIN users u ON u.id=s.lecturer_id WHERE b.student_id=? AND b.status='Approved' AND DATE_FORMAT(s.slot_date,'%Y-%m')=?");$q->execute([$uid,$m]);$events=[];foreach($q as $r)$events[(int)date('j',strtotime($r['slot_date']))][]=$r;
 $days=(int)date('t',strtotime($m.'-01'));$offset=(int)date('N',strtotime($m.'-01'));header_html('Calendar');echo '<h1>Consultation Calendar · '.e(date('F Y',strtotime($m.'-01'))).'</h1><p><a class="button" href="?action=calendar&month='.date('Y-m',strtotime($m.'-01 -1 month')).'">Previous</a> <a class="button" href="?action=calendar&month='.date('Y-m',strtotime($m.'-01 +1 month')).'">Next</a></p><div class="calendar">';
 foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d)echo '<b>'.$d.'</b>';for($i=1;$i<$offset;$i++)echo '<div></div>';for($d=1;$d<=$days;$d++){echo '<div><b>'.$d.'</b>';foreach($events[$d]??[] as $ev)echo '<small>'.e(substr($ev['start_time'],0,5).' '.$ev['lecturer']).'</small>';echo '</div>';}echo '</div>';footer_html();exit;
}
