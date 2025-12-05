<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Task Monitoring'); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css'); ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?= $this->renderSection('content') ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js" integrity="sha512-+0p5wrG1n6P7xSEKlfSgBXGQsILz8qEq8RRIln8E+7S3w7Dnk3a1JpN96CB2TF+qsSVqZLfHu7xZ1dIazcZ6eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        window.APP_CONFIG = {
            apiUrl: '<?= site_url('api'); ?>',
            websocketUrl: '<?= env('app.websocketUrl', 'ws://localhost:8081'); ?>',
            dashboardUrl: '<?= site_url('/'); ?>',
            currentUser: <?= json_encode(session('user') ?? null); ?>
        };
    </script>
    <script src="<?= base_url('assets/js/dashboard.js'); ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>

