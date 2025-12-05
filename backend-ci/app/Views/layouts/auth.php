<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Task Monitoring - Login'); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css'); ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?= $this->renderSection('content') ?>

    <script>
        window.APP_CONFIG = {
            apiUrl: '<?= site_url('api'); ?>',
            dashboardUrl: '<?= site_url('/'); ?>'
        };
    </script>
    <script src="<?= base_url('assets/js/auth.js'); ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>

