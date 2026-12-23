<?php
require __DIR__.'/includes/init.php';require __DIR__.'/includes/cards.php';
$group=field('group',$_GET);$city=field('city',$_GET);$urgency=field('urgency',$_GET);
if(!in_array($group,BLOOD_GROUPS,true))$group='';
if(chars($city)>80)$city='';
if(!in_array($urgency,['routine','urgent'],true))$urgency='';
$where=["status='approved'","needed_by>=CURRENT_DATE()"];$params=[];
if($group!==''){$where[]='blood_group=?';$params[]=$group;}
if($city!==''){$where[]='LOCATE(?,city)>0';$params[]=$city;}
if($urgency!==''){$where[]='urgency=?';$params[]=$urgency;}
$condition=implode(' AND ',$where);
$q=db()->prepare("SELECT COUNT(*) FROM blood_requests WHERE $condition");$q->execute($params);$total=(int)$q->fetchColumn();
$pages=max(1,(int)ceil($total/12));$page=min($pages,max(1,(int)field('page',$_GET)));$offset=($page-1)*12;
$q=db()->prepare("SELECT id,blood_group,city,hospital,units,needed_by,urgency,is_demo FROM blood_requests WHERE $condition ORDER BY FIELD(urgency,'urgent','routine'),needed_by,id DESC LIMIT 12 OFFSET $offset");
$q->execute($params);$requests=$q->fetchAll();
$pageTitle='Blood requests';require __DIR__.'/includes/header.php';
?>
<div class="page-heading heading-row"><div><div class="eyebrow">COMMUNITY REQUESTS</div><h1>Active blood requests</h1><p>Browse approved, unexpired requests from the community.</p></div><a class="btn btn-primary" href="request.php">+ Submit a request</a></div>
<form class="panel filter-panel" method="get"><div class="filter-grid">
<div><label class="form-label" for="group">Blood group</label><select class="form-select" name="group" id="group"><?= groupOptions($group,true) ?></select></div>
<div><label class="form-label" for="city">City</label><input class="form-control" name="city" id="city" value="<?= e($city) ?>" maxlength="80" placeholder="e.g. Lahore"></div>
<div><label class="form-label" for="urgency">Urgency</label><select class="form-select" name="urgency" id="urgency"><option value="">All requests</option><option value="urgent" <?= $urgency==='urgent'?'selected':'' ?>>Urgent</option><option value="routine" <?= $urgency==='routine'?'selected':'' ?>>Routine</option></select></div>
<button class="btn btn-primary">Filter requests</button></div><div class="filter-bottom"><span class="subtle">Only approved and unexpired requests are public.</span><a class="card-link" href="requests.php">Reset filters</a></div></form>
<div class="section-heading results-heading"><div><h2><?= e($total) ?> <?= $total===1?'request':'requests' ?> found</h2><p>Sorted by urgency and required date.</p></div></div>
<?php if($requests): ?><div class="cards-grid"><?php foreach($requests as $request) requestCard($request); ?></div>
<?php if($pages>1): ?><nav class="pagination-bar" aria-label="Request pages"><span>Page <?= $page ?> of <?= $pages ?></span><?php $filters=['group'=>$group,'city'=>$city,'urgency'=>$urgency]; if($page>1): ?><a class="btn btn-outline-primary" href="?<?= e(http_build_query($filters+['page'=>$page-1])) ?>">← Previous</a><?php endif; if($page<$pages): ?><a class="btn btn-outline-primary" href="?<?= e(http_build_query($filters+['page'=>$page+1])) ?>">Next →</a><?php endif; ?></nav><?php endif; ?>
<?php else: ?><div class="panel empty-state"><div class="empty-icon">+</div><h2>No matching requests</h2><p>Try changing the filters or submit a new request.</p><a class="btn btn-primary" href="request.php">New request</a></div><?php endif; ?>
<?php require __DIR__.'/includes/footer.php'; ?>
