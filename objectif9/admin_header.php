
<?php // admin_header.php : début commun des pages d'administration (attend $pageTitle) ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?= e($pageTitle) ?> - Administration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <ul class="menu">
            <li><a href="admin.php">Proposals</a></li>
            <li><a href="admin_users.php">Users</a></li>
            <li><a href="index.php">Site</a></li>
            <li><a href="admin_logout.php">Logout (<?= e($_SESSION['admin_username']) ?>)</a></li>
        </ul>
    </nav>
</header>
 
