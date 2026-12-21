<?php
// Dashboard page. Uses authenticated context from index.php.
if($a==='dashboard'){
 if($role==='Student'){
  $q=$pdo->prepare("SELECT status,COUNT(*) n FROM bookings WHERE student_id=? GROUP BY status");$q->execute([$uid]);$counts=[];foreach($q as $r)$counts[$r['status']]=$r['n'];
  $q=$pdo->prepare("SELECT b.status,s.slot_date,s.start_time,s.end_time,s.consultation_type,u.name other_name FROM bookings b JOIN consultation_slots s ON s.id=b.slot_id JOIN users u ON u.id=s.lecturer_id WHERE b.student_id=? ORDER BY b.id DESC LIMIT 6");$q->execute([$uid]);$rows=$q->fetchAll();
 }else{
  $q=$pdo->prepare("SELECT b.status,COUNT(*) n FROM bookings b JOIN consultation_slots s ON s.id=b.slot_id WHERE s.lecturer_id=? GROUP BY b.status");$q->execute([$uid]);$counts=[];foreach($q as $r)$counts[$r['status']]=$r['n'];
  $q=$pdo->prepare("SELECT b.status,s.slot_date,s.start_time,s.end_time,s.consultation_type,u.name other_name FROM bookings b JOIN consultation_slots s ON s.id=b.slot_id JOIN users u ON u.id=b.student_id WHERE s.lecturer_id=? ORDER BY b.id DESC LIMIT 6");$q->execute([$uid]);$rows=$q->fetchAll();
 }
 header_html('Dashboard');echo '<h1>Welcome, '.e(me()['name']).'!</h1><div class="stats">';
 foreach(['Pending','Approved',$role==='Student'?'Completed':'Rejected'] as $c)echo '<div class="box"><small>'.$c.'</small><h2>'.(int)($counts[$c]??0).'</h2></div>';
 echo '</div><div class="box"><h2>Recent Activity</h2>'.table_rows($rows,$role).'</div>';footer_html();exit;
}
