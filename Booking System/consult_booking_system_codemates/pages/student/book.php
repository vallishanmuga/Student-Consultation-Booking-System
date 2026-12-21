<?php
// Book page. Uses authenticated context from index.php.
if($a==='book'&&$role==='Student'){
 $sid=(int)($_GET['slot']??$_POST['slot']??0);$q=$pdo->prepare("SELECT s.*,u.name lecturer FROM consultation_slots s JOIN users u ON u.id=s.lecturer_id WHERE s.id=? AND s.is_active=1");$q->execute([$sid]);$s=$q->fetch();
 if(!$s){flash('Slot not found.');go('index.php?action=slots');}
 if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf();try{$pdo->beginTransaction();$l=$pdo->prepare("SELECT id FROM consultation_slots WHERE id=? AND is_active=1 FOR UPDATE");$l->execute([$sid]);if(!$l->fetch())throw new Exception('Slot unavailable.');
  $c=$pdo->prepare("SELECT id FROM bookings WHERE slot_id=? AND status IN('Pending','Approved') FOR UPDATE");$c->execute([$sid]);if($c->fetch())throw new Exception('This slot has already been booked.');
  if(strtotime($s['slot_date'].' '.$s['start_time'])<=time())throw new Exception('This slot is in the past.');
  $i=$pdo->prepare("INSERT INTO bookings(student_id,slot_id,remarks,status) VALUES(?,?,?,'Pending')");$i->execute([$uid,$sid,trim($_POST['remarks']??'')]);$bid=(int)$pdo->lastInsertId();notice($pdo,$s['lecturer_id'],$bid,'New Request',me()['name'].' submitted a consultation request.');$pdo->commit();flash('Booking request submitted as Pending.');go('index.php?action=bookings');
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$err=$e->getMessage();}
 }
 header_html('Book Consultation');echo '<div class="box narrow"><h1>Book Consultation</h1><h3>'.e($s['lecturer']).'</h3><p>'.e($s['slot_date']).' · '.e(substr($s['start_time'],0,5)).'–'.e(substr($s['end_time'],0,5)).' · '.e($s['consultation_type']).'</p>';
 if(isset($err))echo '<div class="alert">'.e($err).'</div>';
 echo '<form method="post"><input type="hidden" name="csrf" value="'.e(csrf()).'"><input type="hidden" name="slot" value="'.$sid.'"><label>Reason / remarks (optional)</label><textarea name="remarks"></textarea><button>Submit Booking</button></form></div>';footer_html();exit;
}
