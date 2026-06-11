<?php

$activePage = $activePage ?? '';
$user = $_SESSION['user'];
$initials = strtoupper(substr($user['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'SmartCampus') ?> — SmartCampus</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>Assets/css/style.css">
</head>
<body>
<div class="layout">

 
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-brand">
        <img src="assets/css/download.png" alt="Logo SmartCampus" style="width: 38px; height: auto; display: inline-block; vertical-align: middle; margin-right: 12px;">
        <div class="brand-text">
          SmartCampus
          <div class="brand-sub">Facility Report</div>
        </div>
      </div>
    </div>


    <nav class="sidebar-nav">
      <div class="nav-section-label">Menu</div>
      <a href="<?= BASE_URL ?>?page=dashboard" class="nav-item <?= $activePage === 'dashboard' ? 'active' : '' ?>">
        <span class="icon"></span> Dashboard
      </a>
      <a href="<?= BASE_URL ?>?page=laporan" class="nav-item <?= $activePage === 'laporan' ? 'active' : '' ?>">
        <span class="icon"></span> Data Laporan
      </a>
      <a href="<?= BASE_URL ?>?page=laporan_tambah" class="nav-item <?= $activePage === 'tambah' ? 'active' : '' ?>">
        <span class="icon"></span> Tambah Laporan
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="user-info">
        <div class="user-avatar"><?= $initials ?></div>
        <div>
          <div class="user-name"><?= htmlspecialchars($user['nama']) ?></div>
          <div class="user-role">Operator</div>
        </div>
      </div>
      <a href="<?= BASE_URL ?>?page=logout" class="nav-item" style="color:var(--danger)">
        <span class="icon"></span> Logout
      </a>
    </div>
  </aside>

  <div class="main-content">
    <div class="topbar">
      <div>
        <button class="hamburger" onclick="toggleSidebar()">☰</button>
        <div class="topbar-title"><?= htmlspecialchars($pageTitle ?? '') ?></div>
        <div class="topbar-sub"><?= htmlspecialchars($pageSubtitle ?? '') ?></div>
      </div>
    </div>
    <div class="content-area">
