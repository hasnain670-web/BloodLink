<?php
require __DIR__.'/includes/init.php';
$pageTitle='About the project';require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div class="eyebrow">TEAM 14 · SEMESTER PROJECT</div><h1>About BloodLink</h1><p>Blood Donor Directory &amp; Request Portal</p></div>
<div class="dashboard-grid">
<section class="panel"><h2>Project brief</h2><p>BloodLink helps people search registered donors by blood group, city and area, and submit blood requests for administrator review.</p><h3>Core modules</h3><ul><li>Donor registration and secure sign-in</li><li>Searchable donor directory and availability management</li><li>Blood request submission and tracking</li><li>Administrator approval, rejection and fulfillment</li></ul>
<h3>Technology stack</h3><div class="tech-tags"><?php foreach(['HTML5','CSS3','JavaScript','Bootstrap 5','PHP 8','jQuery','MySQL / MariaDB'] as $tech): ?><span><?= e($tech) ?></span><?php endforeach;?></div></section>
<section class="panel"><h2>Project team</h2><div class="team-member"><span class="avatar">SA</span><div><strong>Safi Ahmad</strong><small>24MDBCS717</small></div></div><div class="team-member"><span class="avatar">MH</span><div><strong>Muhammad Hasnain</strong><small>24MDBCS648</small></div></div><div class="team-member"><span class="avatar">MM</span><div><strong>Muhammad Maaz Khan</strong><small>24MDBCS665</small></div></div><div class="directory-notice">Academic demonstration — do not use as a replacement for a hospital, blood bank, or emergency response system.</div></section>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
