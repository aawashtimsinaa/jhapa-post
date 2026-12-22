<?php
require __DIR__.'/lib.php';
$n = q('SELECT * FROM news WHERE id=?', [(int)($_GET['id'] ?? 0)])->fetch();
if (!$n) { http_response_code(404); page_top('Not found'); echo '<p>News not found.</p>'; page_end(); exit; }
page_top($n['title'].' - '.SITE_NAME);
echo '<article><small>'.e($n['category']).' · '.e(date('M j, Y g:i A', strtotime($n['created_at']))).'</small><h1>'.e($n['title']).'</h1>';
if ($n['image']) echo '<img src="uploads/'.e($n['image']).'" alt="">';
echo '<p>'.nl2br(e($n['body'])).'</p></article>';
page_end();
