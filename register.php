<?php
require __DIR__ . '/includes/init.php';
if (userId()) redirect(role()==='admin'?'admin.php':'dashboard.php');
$errors = [];
$name=field('name',$_POST); $email=field('email',$_POST);
$group=field('group',$_POST); $city=field('city',$_POST); $area=field('area',$_POST); $phone=field('phone',$_POST);
$available=!isPost() || field('available',$_POST)==='1';
$consent=field('consent',$_POST)==='1';
if (isPost()) {
    checkCsrf();
    $password=rawField('password',$_POST);
    if (!validText($name,2,100)) $errors[]='Enter a valid full name (2–100 characters).';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190) $errors[]='Enter a valid email address.';
    if (!in_array($group,BLOOD_GROUPS,true)) $errors[]='Select a blood group.';
    if (!validText($city,2,80)) $errors[]='Enter a valid city.';
    if (!validText($area,2,100)) $errors[]='Enter a valid area.';
    if (!validPhone($phone)) $errors[]='Enter a valid phone number (7–15 digits).';
    if (!validPassword($password)) $errors[]='Choose a password of 8–72 bytes.';
    if ($password!==rawField('confirm_password',$_POST)) $errors[]='Passwords do not match.';
    if (!$consent) $errors[]='Consent is required to publish a directory listing.';
    if (!$errors) {
        $p=db();
        try {
            $p->beginTransaction();
            $q=$p->prepare('INSERT INTO users(email,password_hash) VALUES(?,?)');
            $q->execute([strtolower($email),password_hash($password,PASSWORD_DEFAULT)]);
            $id=(int)$p->lastInsertId();
            $q=$p->prepare('INSERT INTO donors(user_id,full_name,blood_group,city,area,phone,available) VALUES(?,?,?,?,?,?,?)');
            $q->execute([$id,$name,$group,$city,$area,$phone,$available?1:0]);
            $p->commit();
            session_regenerate_id(true);
            $_SESSION=['uid'=>$id,'role'=>'donor'];
            flash('success','Registration successful. Your listing is pending admin approval.');
            redirect('dashboard.php');
        } catch(PDOException $ex) {
            if($p->inTransaction()) $p->rollBack();
            $errors[]=$ex->getCode()==='23000'?'This email cannot be registered. If you already have an account, sign in.':'Registration could not be completed. Please try again.';
            if($ex->getCode()!=='23000') error_log('BloodLink: donor registration failed.');
        }
    }
}
$pageTitle='Become a donor'; require __DIR__.'/includes/header.php';
?>
<div class="form-layout">
<aside class="form-aside"><div class="eyebrow">JOIN THE COMMUNITY</div><h1>Become a blood donor.</h1><p>Your donor profile helps people search for willing donors in their area.</p><ul class="feature-list"><li><span>✓</span> Choose your blood group and location</li><li><span>✓</span> Manage your availability any time</li><li><span>✓</span> Contact details only shared with administrators</li></ul><div class="aside-note">All new profiles require admin approval before appearing in the directory.</div></aside>
<section class="panel form-panel"><h2>Create your donor account</h2><p class="subtle">All fields are required unless indicated.</p><?php showErrors($errors); ?>
<form method="post" class="form-stack"><?= csrfField() ?>
<div class="field-grid"><div><label class="form-label" for="name">Full name</label><input class="form-control" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required autocomplete="name"></div><div><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="190" required autocomplete="email"></div></div>
<div class="field-grid"><div><label class="form-label" for="group">Blood group</label><select class="form-select" id="group" name="group" required><?= groupOptions($group) ?></select></div><div><label class="form-label" for="phone">Phone number</label><input class="form-control" type="tel" id="phone" name="phone" value="<?= e($phone) ?>" maxlength="30" placeholder="0300 1234567" required autocomplete="tel"></div></div>
<div class="field-grid"><div><label class="form-label" for="city">City</label><input class="form-control" id="city" name="city" value="<?= e($city) ?>" maxlength="80" required></div><div><label class="form-label" for="area">Area / neighborhood</label><input class="form-control" id="area" name="area" value="<?= e($area) ?>" maxlength="100" required></div></div>
<div class="field-grid"><div><label class="form-label" for="password">Password</label><div class="password-wrap"><input class="form-control" type="password" id="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password"><button class="password-toggle" type="button" data-password="password">Show</button></div><small class="subtle">At least 8 characters; maximum 72 bytes.</small></div><div><label class="form-label" for="confirm_password">Confirm password</label><input class="form-control" type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password"></div></div>
<label class="checkbox-label"><input type="checkbox" name="available" value="1" <?= $available?'checked':'' ?>> I am currently willing to be contacted about a donation.</label>
<label class="checkbox-label"><input type="checkbox" name="consent" value="1" <?= $consent?'checked':'' ?> required> I consent to publishing my first name, blood group, city, area and availability after approval.</label>
<button class="btn btn-primary btn-large" type="submit">Create donor account →</button><p class="form-foot">Already registered? <a href="login.php">Sign in</a></p>
</form></section></div>
<?php require __DIR__.'/includes/footer.php'; ?>
