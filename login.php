<?php
require __DIR__.'/includes/init.php';
if(userId()) redirect(role()==='admin'?'admin.php':'dashboard.php');
$errors=[]; $email=field('email',$_POST);
if(isPost()) {
    checkCsrf();
    $attempts=$_SESSION['login_attempts']??[];
    $attempts=array_values(array_filter($attempts,fn($t)=>$t>time()-300));
    $_SESSION['login_attempts']=$attempts;
    if(count($attempts)>=5) $errors[]='Too many attempts in this session. Wait 5 minutes and try again.';
    else {
        $_SESSION['login_attempts'][]=time();
        $password=rawField('password',$_POST);
        if(strlen($email)<=190 && validPassword($password)) {
            $q=db()->prepare('SELECT id,password_hash,role FROM users WHERE email=?');
            $q->execute([strtolower($email)]); $user=$q->fetch();
            if($user && password_verify($password,$user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION=['uid'=>(int)$user['id'],'role'=>$user['role']];
                flash('success','Welcome back!');
                redirect($user['role']==='admin'?'admin.php':'dashboard.php');
            }
        }
        $errors[]='Incorrect email or password.';
    }
}
$pageTitle='Sign in'; require __DIR__.'/includes/header.php';
?>
<div class="center-form"><section class="panel form-panel"><div class="form-symbol">♥</div><h1>Welcome back</h1><p class="subtle">Sign in to manage your donor account or administer the portal.</p><?php showErrors($errors); ?>
<form method="post" class="form-stack"><?= csrfField() ?><div><label for="email" class="form-label">Email address</label><input type="email" class="form-control" id="email" name="email" maxlength="190" value="<?= e($email) ?>" required autocomplete="username"></div>
<div><label for="password" class="form-label">Password</label><div class="password-wrap"><input type="password" class="form-control" id="password" name="password" required autocomplete="current-password"><button type="button" class="password-toggle" data-password="password">Show</button></div></div>
<button type="submit" class="btn btn-primary btn-large">Sign in →</button><p class="form-foot">New donor? <a href="register.php">Create an account</a></p></form></section></div>
<?php require __DIR__.'/includes/footer.php'; ?>
