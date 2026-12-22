<?php
require __DIR__.'/lib.php';
$cat = is_string($_GET['cat'] ?? null) && in_array($_GET['cat'], CATEGORIES, true) ? $_GET['cat'] : null;
$page = max(1, min(10000, (int)($_GET['page'] ?? 1)));
$offset = ($page - 1) * 12;
$where = $cat ? 'WHERE category=?' : '';
$rows = q("SELECT * FROM news $where ORDER BY created_at DESC, id DESC LIMIT 13 OFFSET $offset", $cat ? [$cat] : [])->fetchAll();
$more = count($rows) > 12;
page_top($cat ? "$cat - ".SITE_NAME : SITE_NAME);
if (!$rows) echo '<p>No news yet.</p>';
echo '<div class="grid">';
foreach (array_slice($rows, 0, 12) as $n) {
    echo '<a class="card" href="article.php?id='.(int)$n['id'].'">';
    if ($n['image']) echo '<img src="uploads/'.e($n['image']).'" alt="">';
    echo '<small>'.e($n['category']).' · '.e(date('M j, Y', strtotime($n['created_at']))).'</small><h2>'.e($n['title']).'</h2></a>';
}
echo '</div><p class="pager">';
$c = $cat ? '&cat='.urlencode($cat) : '';
if ($page > 1) echo '<a href="?page='.($page-1).e($c).'">&larr; Newer</a> ';
if ($more) echo '<a href="?page='.($page+1).e($c).'">Older &rarr;</a>';
echo '</p>';
page_end();
