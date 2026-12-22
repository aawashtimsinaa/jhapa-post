<?php
require __DIR__.'/lib.php';
start();

db()->exec('CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
db()->exec('CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(250) NOT NULL, category VARCHAR(50) NOT NULL,
  body MEDIUMTEXT NOT NULL, image VARCHAR(100) NULL, created_at DATETIME NOT NULL, INDEX(category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
db()->exec('CREATE TABLE IF NOT EXISTS login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) NOT NULL, at INT NOT NULL, INDEX(ip, at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

if (q('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) exit('Already installed. Delete install.php.');

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $u = post('username'); $p = post('password');
    if ($SETUP_KEY === 'CHANGE-ME') $msg = 'First change $SETUP_KEY in config.php.';
    elseif (!hash_equals($SETUP_KEY, post('key'))) { sleep(2); $msg = 'Wrong setup key.'; }
    elseif (strlen($u) < 4 || strlen($u) > 50 || strlen($p) < 12) $msg = 'Username: 4-50 characters. Password: at least 12.';
    else {
        q('INSERT INTO admins (username,password) VALUES (?,?)', [$u, password_hash($p, PASSWORD_DEFAULT)]);
        exit('Admin created. Now DELETE install.php, then open admin/login.php');
    }
}
page_top('Install');
echo '<form method="post" class="box"><h2>Create admin account</h2><p class="err">'.e($msg).'</p>'.csrf_field().
 '<label>Setup key<input type="password" name="key" required></label>
  <label>Username<input name="username" required></label>
  <label>Password (12+ characters)<input type="password" name="password" required></label>
  <button>Create</button></form>';
page_end();
