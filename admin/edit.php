<?php
require __DIR__.'/../lib.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$n = ['title'=>'', 'category'=>CATEGORIES[0], 'body'=>'', 'image'=>null];
if ($id) { $n = q('SELECT * FROM news WHERE id=?', [$id])->fetch() ?: exit('Not found'); }
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $n['title'] = post('title'); $n['category'] = post('category'); $n['body'] = post('body');
    $old = $n['image'];
    $err = $_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($n['title'] === '' || $n['body'] === '' || !in_array($n['category'], CATEGORIES, true)) $msg = 'Fill in all fields.';
    elseif (mb_strlen($n['title']) > 250) $msg = 'Title is too long.';
    elseif ($err !== UPLOAD_ERR_NO_FILE) {
        if ($err !== UPLOAD_ERR_OK || $_FILES['image']['size'] > 2*1024*1024) $msg = 'Photo must be under 2 MB.';
        else {
            $tmp = $_FILES['image']['tmp_name'];
            $types = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
            if (!isset($types[$mime]) || !getimagesize($tmp)) $msg = 'Only JPG, PNG or WEBP photos.';
            else {
                $name = bin2hex(random_bytes(16)).'.'.$types[$mime];
                if (move_uploaded_file($tmp, __DIR__.'/../uploads/'.$name)) $n['image'] = $name;
                else $msg = 'Could not save photo. Check the uploads folder permission.';
            }
        }
    }
    if ($msg === '') {
        if ($id) q('UPDATE news SET title=?,category=?,body=?,image=? WHERE id=?', [$n['title'],$n['category'],$n['body'],$n['image'],$id]);
        else q('INSERT INTO news (title,category,body,image,created_at) VALUES (?,?,?,?,?)', [$n['title'],$n['category'],$n['body'],$n['image'],date('Y-m-d H:i:s')]);
        if ($old && $old !== $n['image']) @unlink(__DIR__.'/../uploads/'.basename($old));
        header('Location: index.php'); exit;
    }
}
page_top($id ? 'Edit news' : 'Add news', '../');
echo '<p><a href="index.php">&larr; Back</a></p><p class="err">'.e($msg).'</p><form method="post" enctype="multipart/form-data" class="box wide">'.csrf_field().
 '<label>Title<input name="title" maxlength="250" required value="'.e($n['title']).'"></label><label>Category<select name="category">';
foreach (CATEGORIES as $c) echo '<option'.($c === $n['category'] ? ' selected' : '').'>'.e($c).'</option>';
echo '</select></label><label>News<textarea name="body" rows="14" required>'.e($n['body']).'</textarea></label>
<label>Photo (JPG/PNG/WEBP, max 2 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label><button>Publish</button></form>';
page_end();
