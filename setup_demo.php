<?php
// Run once after importing database/schema.sql, then DELETE this file.
require_once __DIR__.'/includes/bootstrap.php';
$accounts=[
 ['Systemadministrator','admin@charite-demo.local','admin','ChangeMe123!'],
 ['Dr. Beispiel','arzt@charite-demo.local','doctor','ChangeMe123!']
];
foreach($accounts as [$name,$email,$role,$password]){
 $q=db()->prepare('SELECT id FROM users WHERE email=?');$q->execute([$email]);
 if(!$q->fetch()){$q=db()->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');$q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);}
}
echo 'Demo-Konten angelegt (falls nicht vorhanden). Bitte dieses setup_demo.php jetzt löschen und Passwörter sofort ändern.';
