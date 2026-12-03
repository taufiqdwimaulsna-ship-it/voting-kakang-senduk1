<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/csrf.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Pemilihan Kakang Senduk Ponorogo') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e($baseUrl) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
