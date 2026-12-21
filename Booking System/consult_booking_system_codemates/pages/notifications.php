<?php
// Notifications page. Uses authenticated context from index.php.
if($a==='notifications'){
 if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$id=(int)($_POST['id']??0);if($id){$q=$pdo->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?");$q->execute([$id,$uid]);}else{$q=$pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?");$q->execute([$uid]);}flash('Notification updated.');go('index.php?action=notifications');}
 $q=$pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");$q->execute([$uid]);$rows=$q->fetchAll();header_html('Notifications');echo '<h1>Notifications</h1><form method="post"><input type="hidden" name="csrf" value="'.e(csrf()).'"><button>Mark all as read</button></form><div class="box">';
 foreach($rows as $r)echo '<div class="notification"><div><b>'.e($r['type']).'</b><p>'.e($r['message']).'</p><small>'.e($r['created_at']).'</small></div>'.(!$r['is_read']?'<form method="post"><input type="hidden" name="csrf" value="'.e(csrf()).'"><input type="hidden" name="id" value="'.$r['id'].'"><button>Mark read</button></form>':'').'</div>';
 if(!$rows)echo 'No notifications yet.';echo '</div>';footer_html();exit;
}
