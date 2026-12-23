<?php
require __DIR__.'/includes/init.php';
requireRole('donor');
$p=db(); $errors=[];
$q=$p->prepare('SELECT d.*,u.email FROM donors d JOIN users u ON u.id=d.user_id WHERE d.user_id=?');
$q->execute([userId()]); $donor=$q->fetch();
if (!$donor) { http_response_code(404); exit('Donor profile not found.'); }
if(isPost()){
    checkCsrf();
    $action=field('action',$_POST);
    if($action==='availability'){
        $value=field('available',$_POST);
        if(!in_array($value,['0','1'],true)) $errors[]='Choose a valid availability status.';
        else {
            $q=$p->prepare('UPDATE donors SET available=? WHERE user_id=?');
            $q->execute([(int)$value,userId()]);
            flash('success','Availability updated.');
            redirect('dashboard.php');
        }
    } elseif($action==='profile'){
        $name=field('name',$_POST);$city=field('city',$_POST);$area=field('area',$_POST);$phone=field('phone',$_POST);$group=field('group',$_POST);
        if(!validText($name,2,100)||!validText($city,2,80)||!validText($area,2,100)||!validPhone($phone)||!in_array($group,BLOOD_GROUPS,true)) $errors[]='Please enter valid profile details.';
        else {
            $q=$p->prepare("UPDATE donors SET full_name=?,city=?,area=?,phone=?,blood_group=?,status='pending' WHERE user_id=?");
            $q->execute([$name,$city,$area,$phone,$group,userId()]);
            flash('success','Profile saved and submitted for admin review.');
            redirect('dashboard.php');
        }
    } else $errors[]='Unknown action.';
}
$q=$p->prepare('SELECT id,blood_group,hospital,city,status,needed_by FROM blood_requests WHERE user_id=? ORDER BY id DESC LIMIT 50');
$q->execute([userId()]);$requests=$q->fetchAll();
$pageTitle='My dashboard'; require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div class="eyebrow">DONOR ACCOUNT</div><h1>Hi, <?= e(publicName($donor['full_name'])) ?>.</h1><p>Manage your donor listing and track requests submitted while signed in.</p></div>
<?php showErrors($errors); ?>
<div class="dashboard-grid">
<section class="panel"><div class="section-heading"><div><h2>Your listing</h2><p><?= e($donor['email']) ?></p></div><?= badge($donor['status']) ?></div>
<div class="profile-summary"><span class="blood-tile"><?= e($donor['blood_group']) ?></span><div><strong><?= e($donor['full_name']) ?></strong><p><?= e($donor['area']) ?>, <?= e($donor['city']) ?></p></div></div>
<div class="directory-notice"><?= match($donor['status']){'approved'=>'Your listing is visible in the public directory.','rejected'=>'Your listing is not public. Update your profile to submit it for review.',default=>'Your listing is awaiting admin review and is not visible publicly.'} ?></div>
<form method="post" class="form-stack"><?= csrfField() ?><input type="hidden" name="action" value="availability"><div><label class="form-label" for="available">Current availability</label><select class="form-select" name="available" id="available"><option value="1" <?= $donor['available']?'selected':'' ?>>Available for contact</option><option value="0" <?= !$donor['available']?'selected':'' ?>>Not currently available</option></select></div><button class="btn btn-primary" type="submit">Save availability</button></form>
</section>
<section class="panel"><h2>Edit profile</h2><p class="subtle">Profile changes require a new admin approval.</p>
<form method="post" class="form-stack"><?= csrfField() ?><input type="hidden" name="action" value="profile"><div class="field-grid"><div><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="<?= e($donor['full_name']) ?>" maxlength="100" required></div><div><label class="form-label" for="group">Blood group</label><select id="group" name="group" class="form-select" required><?= groupOptions($donor['blood_group']) ?></select></div></div><div class="field-grid"><div><label class="form-label" for="city">City</label><input class="form-control" id="city" name="city" value="<?= e($donor['city']) ?>" maxlength="80" required></div><div><label class="form-label" for="area">Area</label><input class="form-control" id="area" name="area" value="<?= e($donor['area']) ?>" maxlength="100" required></div></div><div><label class="form-label" for="phone">Phone</label><input class="form-control" type="tel" id="phone" name="phone" value="<?= e($donor['phone']) ?>" maxlength="30" required></div><button type="submit" class="btn btn-outline-primary">Update profile</button></form>
</section>
</div>
<section class="panel section-space"><div class="section-heading"><div><h2>My blood requests</h2><p>Follow the moderation status of your submissions.</p></div><a href="request.php" class="btn btn-primary">New request</a></div>
<?php if($requests): ?><div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Group</th><th>Hospital / city</th><th>Needed by</th><th>Status</th></tr></thead><tbody><?php foreach($requests as $r): ?><tr><td>#<?= e($r['id']) ?></td><td><?= e($r['blood_group']) ?></td><td><?= e($r['hospital']) ?>, <?= e($r['city']) ?></td><td><?= e(formatDate($r['needed_by'])) ?></td><td><?= badge($r['status']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p class="subtle">You have not submitted a blood request yet.</p><?php endif; ?>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
