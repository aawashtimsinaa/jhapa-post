<?php
require __DIR__.'/../lib.php';
require_admin();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $hash = q('SELECT password FROM admins WHERE id=?', [$_SESSION['admin']])->fetchColumn();
    if (!password_verify(post('old'), $hash)) { sleep(2); $msg = 'Current password is wrong.'; }
    elseif (strlen(post('new')) < 12) $msg = 'New password needs at least 12 characters.';
    else {
        $new = password_hash(post('new'), PASSWORD_DEFAULT);
        q('UPDATE admins SET password=? WHERE id=?', [$new, $_SESSION['admin']]);
        session_regenerate_id(true);
        $_SESSION['ph'] = hash('sha256', $new);
        $msg = 'Password changed.';
    }
}
page_top('Change password', '../');
echo '<p><a href="index.php">&larr; Back</a></p><form method="post" class="box"><p class="err">'.e($msg).'</p>'.csrf_field().
 '<label>Current password<input type="password" name="old" required></label><label>New password<input type="password" name="new" required></label><button>Change</button></form>';
page_end();
