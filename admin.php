<?php
require __DIR__.'/includes/init.php';
requireRole('admin');
$p=db();$errors=[];
$tab=field('tab',$_GET)==='requests'?'requests':'donors';
if(isPost()){
    checkCsrf();
    $kind=field('kind',$_POST);$status=field('status',$_POST);
    $id=filter_var(field('id',$_POST),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
    $valid=$kind==='donor'?['pending','approved','rejected']:($kind==='request'?['pending','approved','fulfilled','rejected']:[]);
    if($id===false||!in_array($status,$valid,true)) $errors[]='Invalid moderation action.';
    else{
        $table=$kind==='donor'?'donors':'blood_requests';
        $q=$p->prepare("UPDATE $table SET status=? WHERE id=?");
        $q->execute([$status,$id]);
        flash('success',$q->rowCount()?'Record updated successfully.':'No change was required, or the record no longer exists.');
        redirect('admin.php?tab='.($kind==='donor'?'donors':'requests'));
    }
}
$stats=$p->query("SELECT (SELECT COUNT(*) FROM donors) AS donors,
 (SELECT COUNT(*) FROM donors WHERE status='pending') AS donor_pending,
 (SELECT COUNT(*) FROM blood_requests WHERE status='pending') AS request_pending,
 (SELECT COUNT(*) FROM blood_requests WHERE status='fulfilled') AS fulfilled")->fetch();
$status=field('status',$_GET);
$group=field('group',$_GET);$city=field('city',$_GET);
$statuses=$tab==='donors'?['pending','approved','rejected']:['pending','approved','fulfilled','rejected'];
if(!in_array($status,$statuses,true))$status='';
if(!in_array($group,BLOOD_GROUPS,true))$group='';
if(chars($city)>80)$city='';
$where=['1=1'];$params=[];
if($status!==''){$where[]='r.status=?';$params[]=$status;}
if($group!==''){$where[]='r.blood_group=?';$params[]=$group;}
if($city!==''){$where[]='LOCATE(?,r.city)>0';$params[]=$city;}
$condition=implode(' AND ',$where);
$from=$tab==='donors'?'donors r JOIN users u ON r.user_id=u.id':'blood_requests r';
$q=$p->prepare("SELECT COUNT(*) FROM $from WHERE $condition");$q->execute($params);$total=(int)$q->fetchColumn();
$pages=max(1,(int)ceil($total/15));$page=min($pages,max(1,(int)field('page',$_GET)));$offset=($page-1)*15;
$select=$tab==='donors'?'r.*,u.email':'r.*';
$q=$p->prepare("SELECT $select FROM $from WHERE $condition ORDER BY (r.status='pending') DESC,r.id DESC LIMIT 15 OFFSET $offset");
$q->execute($params);$records=$q->fetchAll();
$pageTitle='Admin dashboard';require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div class="eyebrow">ADMINISTRATION</div><h1>Moderation dashboard</h1><p>Review submissions, manage publication, and coordinate blood requests.</p></div>
<?php showErrors($errors); ?>
<section class="stats-strip admin-stats"><div><span class="stat-label">All donors</span><strong><?= e($stats['donors']) ?></strong></div><div><span class="stat-label">Pending donors</span><strong><?= e($stats['donor_pending']) ?></strong></div><div><span class="stat-label">Pending requests</span><strong><?= e($stats['request_pending']) ?></strong></div><div><span class="stat-label">Fulfilled requests</span><strong><?= e($stats['fulfilled']) ?></strong></div></section>
<div class="tabs" aria-label="Moderation sections"><a class="<?= $tab==='donors'?'selected':'' ?>" href="admin.php?tab=donors">Donor profiles <span><?= e($stats['donor_pending']) ?></span></a><a class="<?= $tab==='requests'?'selected':'' ?>" href="admin.php?tab=requests">Blood requests <span><?= e($stats['request_pending']) ?></span></a></div>
<section class="panel">
<div class="section-heading"><div><h2><?= $tab==='donors'?'Review donor profiles':'Review blood requests' ?></h2><p><?= e($total) ?> matching records. Contact information is private.</p></div></div>
<form method="get" class="admin-filters filter-grid"><input type="hidden" name="tab" value="<?= e($tab) ?>"><div><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">All statuses</option><?php foreach($statuses as $s): ?><option value="<?= e($s) ?>" <?= $status===$s?'selected':'' ?>><?= e(ucfirst($s)) ?></option><?php endforeach;?></select></div><div><label class="form-label" for="group">Blood group</label><select class="form-select" id="group" name="group"><?= groupOptions($group,true) ?></select></div><div><label class="form-label" for="city">City</label><input class="form-control" id="city" name="city" maxlength="80" value="<?= e($city) ?>"></div><button class="btn btn-outline-primary">Apply filters</button></form>
<?php if($records): ?><div class="table-responsive admin-table"><table class="table"><thead><tr><th><?= $tab==='donors'?'Donor / contact':'Requester / contact' ?></th><th>Blood group / location</th><th><?= $tab==='donors'?'Availability':'Details' ?></th><th>Status</th><th>Moderation</th></tr></thead><tbody>
<?php foreach($records as $r): ?><tr><td><strong><?= e($tab==='donors'?$r['full_name']:$r['requester_name']) ?></strong><?php if($r['is_demo']): ?> <span class="demo-tag">Demo</span><?php endif;?><br><small>#<?= e($r['id']) ?> · <?= e($r['phone']) ?></small><?php if($tab==='donors'): ?><br><small><?= e($r['email']) ?></small><?php endif;?></td><td><strong class="red-text"><?= e($r['blood_group']) ?></strong><br><?= e($r['city']) ?><?php if($tab==='donors'): ?><br><small><?= e($r['area']) ?></small><?php else: ?><br><small><?= e($r['hospital']) ?></small><?php endif; ?></td>
<td><?php if($tab==='donors'): ?><?= badge($r['available']?'available':'unavailable') ?><?php else: ?><?= badge($r['urgency']) ?><br><small><?= e($r['units']) ?> units · <?= e(formatDate($r['needed_by'])) ?></small><?php if($r['notes']!==''): ?><details><summary>Notes</summary><p class="admin-notes"><?= e($r['notes']) ?></p></details><?php endif;?><a class="card-link small-link" href="admin.php?<?= e(http_build_query(['tab'=>'donors','status'=>'approved','group'=>$r['blood_group'],'city'=>$r['city']])) ?>">Matching profiles →</a><?php endif;?></td>
<td><?= badge($r['status']) ?></td>
<td><form method="post" class="moderation-form"><?= csrfField() ?><input type="hidden" name="kind" value="<?= $tab==='donors'?'donor':'request' ?>"><input type="hidden" name="id" value="<?= e($r['id']) ?>"><label class="visually-hidden" for="status-<?= e($r['id']) ?>">New status for record <?= e($r['id']) ?></label><select class="form-select form-select-sm" id="status-<?= e($r['id']) ?>" name="status"><?php foreach($statuses as $s): ?><option value="<?= e($s) ?>" <?= $r['status']===$s?'selected':'' ?>><?= e(ucfirst($s)) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-primary" type="submit">Save</button></form></td></tr><?php endforeach;?>
</tbody></table></div>
<?php if($pages>1): ?><nav class="pagination-bar" aria-label="Moderation pages"><span>Page <?= $page ?> of <?= $pages ?></span><?php $filters=['tab'=>$tab,'group'=>$group,'city'=>$city,'status'=>$status]; if($page>1): ?><a class="btn btn-outline-primary" href="?<?= e(http_build_query($filters+['page'=>$page-1])) ?>">← Previous</a><?php endif; if($page<$pages): ?><a class="btn btn-outline-primary" href="?<?= e(http_build_query($filters+['page'=>$page+1])) ?>">Next →</a><?php endif; ?></nav><?php endif; ?>
<?php else: ?><div class="empty-state"><h3>No matching records</h3><p>Try adjusting filters.</p></div><?php endif;?>
</section>
<div class="directory-notice section-space"><strong>Coordination guidance:</strong> Administrators arrange contact manually; this portal does not verify clinical eligibility, compatibility, or actual donation completion.</div>
<?php require __DIR__.'/includes/footer.php'; ?>
