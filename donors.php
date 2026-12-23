<?php
require __DIR__ . '/includes/init.php';
require __DIR__ . '/includes/cards.php';
$group = field('group', $_GET);
$city = field('city', $_GET);
$area = field('area', $_GET);
$available = field('available', $_GET) === '1';
if (!in_array($group, BLOOD_GROUPS, true)) $group = '';
if (chars($city)>80) $city='';
if (chars($area)>100) $area='';
$where = ["status='approved'"]; $params = [];
if ($group !== '') { $where[] = 'blood_group=?'; $params[] = $group; }
if ($city !== '') { $where[] = 'LOCATE(?, city)>0'; $params[] = $city; }
if ($area !== '') { $where[] = 'LOCATE(?, area)>0'; $params[] = $area; }
if ($available) $where[] = 'available=1';
$condition = implode(' AND ', $where);
$statement = db()->prepare("SELECT COUNT(*) FROM donors WHERE $condition"); $statement->execute($params);
$total = (int) $statement->fetchColumn();
$perPage = 12;
$pages = max(1,(int)ceil($total/$perPage));
$page = min($pages, max(1, (int)field('page', $_GET)));
$offset = ($page-1)*$perPage;
$statement = db()->prepare("SELECT id,full_name,blood_group,city,area,available,is_demo FROM donors WHERE $condition ORDER BY available DESC,city,id DESC LIMIT $perPage OFFSET $offset");
$statement->execute($params); $donors = $statement->fetchAll();
$pageTitle = 'Find blood donors';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div class="eyebrow">DONOR DIRECTORY</div><h1>Find a blood donor</h1><p>Search approved profiles by blood group, city or area.</p></div>
<form class="panel filter-panel" method="get">
    <div class="filter-grid">
    <div><label class="form-label" for="group">Blood group</label><select class="form-select" name="group" id="group"><?= groupOptions($group,true) ?></select></div>
    <div><label class="form-label" for="city">City</label><input class="form-control" name="city" id="city" maxlength="80" value="<?= e($city) ?>" placeholder="e.g. Lahore"></div>
    <div><label class="form-label" for="area">Area</label><input class="form-control" name="area" id="area" maxlength="100" value="<?= e($area) ?>" placeholder="e.g. Gulberg"></div>
    <button class="btn btn-primary" type="submit">Search donors</button>
    </div>
    <div class="filter-bottom"><label class="checkbox-label"><input type="checkbox" name="available" value="1" <?= $available ? 'checked' : '' ?>> Available donors only</label><a href="donors.php" class="card-link">Reset filters</a></div>
</form>
<div class="directory-notice"><strong>Privacy first.</strong> Contact details are kept private. Submit a request for administrator coordination. Availability is self-reported, not medical clearance.</div>
<div class="section-heading results-heading"><div><h2><?= e($total) ?> <?= $total===1 ? 'donor' : 'donors' ?> found</h2><p>Showing approved listings<?= $available ? ' marked available' : '' ?>.</p></div><a href="request.php" class="btn btn-outline-primary">Request blood</a></div>
<?php if ($donors): ?>
<div class="cards-grid"><?php foreach ($donors as $donor) donorCard($donor); ?></div>
<?php if ($pages > 1): ?><nav class="pagination-bar" aria-label="Donor pages"><span>Page <?= $page ?> of <?= $pages ?></span><?php $filters=['group'=>$group,'city'=>$city,'area'=>$area,'available'=>$available?'1':'']; if ($page>1): ?><a class="btn btn-outline-primary" href="?<?= e(http_build_query($filters+['page'=>$page-1])) ?>">← Previous</a><?php endif; if($page<$pages): ?><a class="btn btn-outline-primary" href="?<?= e(http_build_query($filters+['page'=>$page+1])) ?>">Next →</a><?php endif; ?></nav><?php endif; ?>
<?php else: ?><div class="panel empty-state"><div class="empty-icon">♥</div><h2>No matching donors</h2><p>Try another blood group, city, or remove the availability filter.</p><a class="btn btn-primary" href="request.php">Submit a blood request</a></div><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
