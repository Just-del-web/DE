<?php $user = current_user(); $notice = take_flash(); ?>
<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($page_title ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css"></head><body>
<header class="top"><a class="brand" href="<?= e(BASE_URL) ?>/index.php"><span class="logo">♥</span><span>Charite<small>KRANKENHAUS</small></span></a>
<div class="topright"><span>Gesundheit. Für ein besseres Leben.</span><?php if($user): ?><a href="<?= e(BASE_URL) ?>/dashboard.php">Mein Bereich</a><a href="<?= e(BASE_URL) ?>/logout.php">Abmelden</a><?php else: ?><a href="<?= e(BASE_URL) ?>/login.php">Anmelden</a><a class="pill" href="<?= e(BASE_URL) ?>/register.php">Registrieren</a><?php endif; ?></div></header>
<nav><a href="<?= e(BASE_URL) ?>/index.php">Startseite</a><a href="<?= e(BASE_URL) ?>/index.php#fachbereiche">Fachbereiche</a><a href="<?= e(BASE_URL) ?>/appointment.php">Termin buchen</a><a href="<?= e(BASE_URL) ?>/index.php#patienten">Patienten</a><a href="<?= e(BASE_URL) ?>/index.php#kontakt">Kontakt</a><?php if($user && $user['role']==='admin'): ?><a href="<?= e(BASE_URL) ?>/admin.php">Verwaltung</a><?php endif; ?></nav>
<main class="container"><?php if($notice): ?><div class="alert <?= e($notice[1]) ?>"><?= e($notice[0]) ?></div><?php endif; ?>
