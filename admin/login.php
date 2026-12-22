<?php
require __DIR__.'/../lib.php';
start();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    q('DELETE FROM login_attempts WHERE at < ?', [time() - 900]);
    // record the attempt before checking, so parallel guesses are all counted
    q('INSERT INTO login_attempts (ip,at) VALUES (?,?)', [$ip, time()]);
    if (q('SELECT COUNT(*) FROM login_attempts WHERE ip=?', [$ip])->fetchColumn() > 5) {
        $msg = 'Too many attempts. Wait 15 minutes.';
    } else {
        $a = q('SELECT * FROM admins WHERE username=?', [post('username')])->fetch();
        if ($a && password_verify(post('password'), $a['password'])) {
            session_regenerate_id(true);
            $_SESSION = ['admin'=>$a['id'], 'ph'=>hash('sha256', $a['password']), 'seen'=>time()];
            q('DELETE FROM login_attempts WHERE ip=?', [$ip]);
            header('Location: index.php'); exit;
        }
        sleep(1);
        $msg = 'Wrong username or password.';
    }
}
page_top('Admin login', '../');
echo '<form method="post" class="box"><h2>Admin login</h2><p class="err">'.e($msg).'</p>'.csrf_field().
 '<label>Username<input name="username" required autocomplete="username"></label>
  <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
  <button>Log in</button></form>';
page_end();
