<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()) redirect('/dashboard.php');$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';$q=db()->prepare('SELECT id,name,email,password_hash,role,active FROM users WHERE email=? LIMIT 1');$q->execute([$email]);$u=$q->fetch();
 if($u && (int)$u['active']===1 && password_verify($password,$u['password_hash'])){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];redirect('/dashboard.php');}
 $error='Anmeldung fehlgeschlagen. Bitte prüfen Sie Ihre Zugangsdaten.';}
$page_title='Anmelden';require __DIR__.'/includes/header.php'; ?>
<div class="box"><h2>Anmelden</h2><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>E-Mail-Adresse<input type="email" name="email" required></label><label>Passwort<input type="password" name="password" required></label><button class="btn">Anmelden</button></form><p>Noch kein Konto? <a href="register.php">Jetzt registrieren</a></p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
