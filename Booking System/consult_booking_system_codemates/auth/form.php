<?php
header_html($a === 'login' ? 'Login' : 'Register');
echo '<section class="auth"><div class="hero"><div class="eyebrow">UNIVERSITI UTARA MALAYSIA</div><h1>Student Consultation Booking System</h1><p>Connect with your lecturers and manage consultation sessions in one convenient place.</p><div class="hero-mark">UUM <span>·</span> UniConnect</div></div><div class="box auth-card"><h2>'.($a === 'login' ? 'Welcome back' : 'Create Student Account').'</h2><p class="muted">'.($a === 'login' ? 'Sign in to continue to your dashboard.' : 'Register with your student details.').'</p>';
if (isset($err)) echo '<div class="alert">'.e($err).'</div>';
echo '<form method="post" action="index.php?action='.$a.'"><input type="hidden" name="csrf" value="'.e(csrf()).'">';
if ($a === 'register') echo '<label>Full name</label><input name="name" autocomplete="name" required><label>Matric number</label><input name="matric" required>';
echo '<label>Email address</label><input type="email" name="email" autocomplete="username" required><label>Password</label><input type="password" name="password" autocomplete="current-password" required '.($a === 'register' ? 'minlength="8"' : '').'><button class="full">'.($a === 'login' ? 'Log in' : 'Create account').'</button></form>';
if ($a === 'login') echo '<p class="auth-switch">New student? <a href="index.php?action=register">Create an account</a></p><div class="demo"><b>Demo accounts</b><br>Student: student@demo.com / password<br>Lecturer: lecturer@demo.com / password</div>';
else echo '<p class="auth-switch"><a href="index.php">Back to login</a></p><small>Lecturer accounts are created by the project administrator.</small>';
echo '</div></section>'; footer_html();
