<?php
require __DIR__.'/includes/init.php';
$errors=[];
$source=isPost()?$_POST:$_GET;
$group=field('group',$source);$city=field('city',$source);
$name=field('name',$_POST);$phone=field('phone',$_POST);$hospital=field('hospital',$_POST);
$units=isPost()?field('units',$_POST):'1';$needed=isPost()?field('needed_by',$_POST):date('Y-m-d');$urgency=isPost()?field('urgency',$_POST):'routine';
$notes=field('notes',$_POST);$consent=field('consent',$_POST)==='1';
if(isPost()){
    checkCsrf();
    if(!validText($name,2,100)) $errors[]='Enter your name.';
    if(!validPhone($phone)) $errors[]='Enter a valid contact phone number.';
    if(!in_array($group,BLOOD_GROUPS,true)) $errors[]='Choose a valid blood group.';
    if(!validText($city,2,80)) $errors[]='Enter a city.';
    if(!validText($hospital,2,120)) $errors[]='Enter a hospital or blood bank name.';
    $unitCount=filter_var($units,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>20]]);
    if($unitCount===false) $errors[]='Units must be a whole number from 1 to 20.';
    $date=preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$needed) ? DateTimeImmutable::createFromFormat('!Y-m-d',$needed) : false;
    if(!$date||$date->format('Y-m-d')!==$needed||$needed<date('Y-m-d')||$needed>date('Y-m-d',strtotime('+1 year'))) $errors[]='Select a date from today through the next year.';
    if(!in_array($urgency,['routine','urgent'],true)) $errors[]='Choose a valid urgency.';
    if(chars($notes)>500) $errors[]='Notes must not exceed 500 characters.';
    if(!$consent) $errors[]='Confirm consent before sending your request.';
    if(!$errors){
        $q=db()->prepare('INSERT INTO blood_requests(user_id,requester_name,phone,blood_group,city,hospital,units,needed_by,urgency,notes) VALUES (?,?,?,?,?,?,?,?,?,?)');
        $q->execute([userId(),$name,$phone,$group,$city,$hospital,$unitCount,$needed,$urgency,$notes]);
        $id=db()->lastInsertId();
        flash('success','Request #'.$id.' submitted successfully. An administrator must review it before publication.');
        redirect(userId()&&role()==='donor'?'dashboard.php':'requests.php');
    }
}
$pageTitle='Submit a blood request';require __DIR__.'/includes/header.php';
?>
<div class="form-layout">
<aside class="form-aside"><div class="eyebrow">REQUEST BLOOD</div><h1>Connect with your community.</h1><p>Tell us the blood group, location and date needed so an administrator can coordinate with willing donors.</p><ul class="feature-list"><li><span>1</span> Complete the request form</li><li><span>2</span> Administrator reviews the details</li><li><span>3</span> Approved request appears publicly</li></ul><div class="aside-note">For an urgent medical situation, contact your hospital or local emergency service directly. This project is not an emergency service.</div></aside>
<section class="panel form-panel"><h2>Blood request form</h2><p class="subtle">Your name and phone are private to administrators.</p><?php showErrors($errors); ?>
<form method="post" class="form-stack"><?= csrfField() ?>
<div class="field-grid"><div><label class="form-label" for="name">Requester name</label><input class="form-control" name="name" id="name" value="<?= e($name) ?>" maxlength="100" required></div><div><label class="form-label" for="phone">Contact phone</label><input class="form-control" type="tel" name="phone" id="phone" value="<?= e($phone) ?>" maxlength="30" required></div></div>
<div class="field-grid"><div><label class="form-label" for="group">Blood group needed</label><select class="form-select" name="group" id="group" required><?= groupOptions($group) ?></select></div><div><label class="form-label" for="units">Units requested</label><input class="form-control" type="number" name="units" id="units" min="1" max="20" value="<?= e($units) ?>" required></div></div>
<div class="field-grid"><div><label class="form-label" for="city">City</label><input class="form-control" name="city" id="city" value="<?= e($city) ?>" maxlength="80" required></div><div><label class="form-label" for="hospital">Hospital or blood bank</label><input class="form-control" name="hospital" id="hospital" value="<?= e($hospital) ?>" maxlength="120" required></div></div>
<div class="field-grid"><div><label class="form-label" for="needed_by">Needed by</label><input class="form-control" type="date" name="needed_by" id="needed_by" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d',strtotime('+1 year')) ?>" value="<?= e($needed) ?>" required></div><div><label class="form-label" for="urgency">Urgency</label><select class="form-select" name="urgency" id="urgency"><option value="routine" <?= $urgency==='routine'?'selected':'' ?>>Routine / planned</option><option value="urgent" <?= $urgency==='urgent'?'selected':'' ?>>Urgent</option></select></div></div>
<div><label class="form-label" for="notes">Additional coordination notes (optional)</label><textarea class="form-control" name="notes" id="notes" rows="3" maxlength="500" data-counter="notes-count" placeholder="Do not include patient names, medical records or sensitive data."><?= e($notes) ?></textarea><small class="subtle" id="notes-count">0 / 500</small></div>
<label class="checkbox-label"><input type="checkbox" name="consent" value="1" <?= $consent?'checked':'' ?> required> I consent to administrator review and publication of the blood group, hospital, city, units, urgency and needed-by date.</label>
<button type="submit" class="btn btn-primary btn-large">Submit blood request →</button>
</form></section></div>
<?php require __DIR__.'/includes/footer.php'; ?>
