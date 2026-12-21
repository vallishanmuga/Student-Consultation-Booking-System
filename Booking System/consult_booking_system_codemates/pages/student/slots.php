<?php
// Slots page. Uses authenticated context from index.php.
if($a==='slots'&&$role==='Student'){
 $q=$pdo->query("SELECT s.*,u.name lecturer FROM consultation_slots s JOIN users u ON u.id=s.lecturer_id WHERE s.is_active=1 AND TIMESTAMP(s.slot_date,s.start_time)>NOW() AND NOT EXISTS(SELECT 1 FROM bookings b WHERE b.slot_id=s.id AND b.status IN('Pending','Approved')) ORDER BY s.slot_date,s.start_time");
 $rows=$q->fetchAll();header_html('Available Consultations');echo '<h1>Available Consultations</h1><div class="grid">';
 foreach($rows as $s)echo '<div class="box"><span class="tag">Available · '.e($s['consultation_type']).'</span><h3>'.e($s['lecturer']).'</h3><p>'.e($s['slot_date']).' · '.e(substr($s['start_time'],0,5)).'–'.e(substr($s['end_time'],0,5)).'</p><p>'.e($s['location']??'').'</p><a class="button" href="index.php?action=book&slot='.$s['id'].'">Book Now</a></div>';
 echo '</div>';if(!$rows)echo '<div class="box">No available slots at the moment.</div>';footer_html();exit;
}
