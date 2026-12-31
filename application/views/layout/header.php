<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? html_escape($title) : 'Toko Makanan' ?></title>
    <?php foreach (array('bootstrap-icons.min', 'adminlte.min', 'dataTables.bootstrap5.min', 'select2.min', 'select2-bootstrap-5-theme.min', 'summernote-bs5.min', 'cropper.min', 'app') as $css): ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/'.$css.'.css') ?>">
    <?php endforeach; ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <span class="brand-link"><span class="brand-text">Toko Makanan</span></span>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content pt-3">
            <div class="container-fluid">