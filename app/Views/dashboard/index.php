<?php use App\Core\Csrf; ob_start(); ?>
<section class="panel"><h1>Welcome, <?= e($user['name']) ?></h1><p>Role: <?= e($user['role_slug']) ?> | Tenant school ID: <?= e($user['school_id'] ?? 'Platform') ?></p><form method="post" action="/logout"><?= Csrf::field() ?><button type="submit">Logout</button></form></section>
<?php $content=ob_get_clean(); require base_path('app/Views/layouts/app.php'); ?>
