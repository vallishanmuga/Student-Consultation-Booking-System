<?php
// Bookings page. Uses authenticated context from index.php.
if($a==='bookings'&&$role==='Student'){
 if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$id=(int)$_POST['id'];$q=$pdo->prepare("SELECT b.*,s.slot_date,s.start_time,s.lecturer_id FROM bookings b JOIN consultation_slots s ON s.id=b.slot_id WHERE b.id=? AND b.student_id=?");$q->execute([$id,$uid]);$b=$q->fetch();if($b&&in_array($b['status'],['Pending','Approved'])&&strtotime($b['slot_date'].' '.$b['start_time'])>time()){$u=$pdo->prepare("UPDATE bookings SET status='Cancelled' WHERE id=? AND status IN('Pending','Approved')");$u->execute([$id]);notice($pdo,$b['lecturer_id'],$id,'Booking Cancelled',me()['name'].' cancelled a consultation booking.');flash('Booking cancelled; slot released.');}else flash('This booking cannot be cancelled.');go('index.php?action=bookings');}
 $q=$pdo->prepare("SELECT b.*,s.slot_date,s.start_time,s.end_time,s.consultation_type,s.location,s.meeting_link,u.name lecturer FROM bookings b JOIN consultation_slots s ON s.id=b.slot_id JOIN users u ON u.id=s.lecturer_id WHERE b.student_id=? ORDER BY s.slot_date DESC");$q->execute([$uid]);$rows=$q->fetchAll();
 header_html('My Bookings');echo '<h1>My Bookings</h1><div class="box">'.booking_table($rows,'student').'</div>';footer_html();exit;
}
