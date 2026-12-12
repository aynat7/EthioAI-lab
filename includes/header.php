<?php
$documentTitle = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . ' — EthioAI Lab' : 'EthioAI Lab — Multilingual AI Data Annotation & Evaluation Platform';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#1E3A5F">
  <title><?= e($documentTitle) ?></title>
  <script>try{document.documentElement.classList.toggle('dark',localStorage.getItem('ethioai-theme')==='dark')}catch(e){}</script>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script src="<?= e(asset_url('assets/js/tailwind.config.js')) ?>"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="min-h-screen bg-surface-subtle text-on-surface font-body antialiased">
