<?php
require __DIR__.'/../lib.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (post('action') === 'logout') { $_SESSION = []; session_destroy(); header('Location: login.php'); exit; }
    if (post('action') === 'delete') {
        $id = (int)post('id');
        $img = q('SELECT image FROM news WHERE id=?', [$id])->fetchColumn();
        q('DELETE FROM news WHERE id=?', [$id]);
        if ($img) @unlink(__DIR__.'/../uploads/'.basename($img));
        header('Location: index.php'); exit;
    }
}
$page = max(1, min(10000, (int)($_GET['page'] ?? 1)));
$rows = q('SELECT id,title,category,created_at FROM news ORDER BY created_at DESC, id DESC LIMIT 31 OFFSET '.(($page-1)*30))->fetchAll();
page_top('Admin', '../');
echo '<p><a class="btn" href="edit.php">+ Add news</a> <a href="password.php">Change password</a></p>
<form method="post">'.csrf_field().'<input type="hidden" name="action" value="logout"><button>Log out</button></form><table>';
foreach (array_slice($rows, 0, 30) as $n) {
    $id = (int)$n['id'];
    echo '<tr><td>'.e($n['title']).'<br><small>'.e($n['category']).' · '.e($n['created_at']).'</small></td>
    <td><a href="edit.php?id='.$id.'">Edit</a></td>
    <td><details><summary>Delete</summary><form method="post">'.csrf_field().'<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="'.$id.'"><button class="danger">Yes, delete</button></form></details></td></tr>';
}
echo '</table><p>';
if ($page > 1) echo '<a href="?page='.($page-1).'">Newer</a> ';
if (count($rows) > 30) echo '<a href="?page='.($page+1).'">Older</a>';
echo '</p>';
page_end();
