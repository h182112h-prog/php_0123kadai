<?php
if (!isset($pageTitle)) {
    $pageTitle = 'HRデータレイク';
}
?><!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="page-body">
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="select.php">HRデータレイク</a>
        <nav class="main-nav">
            <a href="index.php">データ登録</a>
            <a href="select.php">データ一覧</a>
            <a href="login.php">ログイン</a>
        </nav>
    </div>
</header>
<main class="main-container">

