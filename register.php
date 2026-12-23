<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()) redirect('/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$phone=trim($_POST['phone']??'');$password=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10){$error='Bitte geben Sie gültige Daten ein. Das Passwort muss mindestens 10 Zeichen lang sein.';}
 else{$q=db()->prepare('SELECT id FROM users WHERE email=?');$q->execute([$email]);if($q->fetch())$error='Diese E-Mail-Adresse ist bereits registriert.';else{$hash=password_hash($password,PASSWORD_DEFAULT);$q=db()->prepare("INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?, 'patient')");$q->execute([$name,$email,$phone,$hash]);session_regenerate_id(true);$_SESSION['user']=['id'=>(int)db()->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'patient'];flash('Ihr Patienten-Konto wurde erstellt.');redirect('/dashboard.php');}}}
$page_title='Registrierung';require __DIR__.'/includes/header.php'; ?>
<div class="box"><h2>Patientenregistrierung</h2><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Vollständiger Name<input name="name" required maxlength="120"></label><label>E-Mail-Adresse<input type="email" name="email" required></label><label>Telefonnummer<input name="phone" maxlength="30"></label><label>Passwort (mindestens 10 Zeichen)<input type="password" name="password" minlength="10" required></label><button class="btn">Konto erstellen</button></form><p class="muted">Bitte verwenden Sie für dieses Demoprojekt keine echten medizinischen oder besonders sensiblen Daten.</p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
