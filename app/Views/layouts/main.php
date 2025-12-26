<!doctype html>
<html lang="id-ID">

<head>
    <meta charset="utf-8">
    <meta name="base-url" content="<?= base_url() ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title><?= esc($title ?? 'Booking Ruangan') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .05);
            border: 0;
        }

        .room-tag {
            font-size: .75rem;
            padding: .25rem .5rem;
            border-radius: 999px;
            background: #eef2ff;
            margin-right: .25rem;
        }

        .btn-pill {
            border-radius: 999px;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .calendar-cell {
            font-size: .85rem;
            padding: .5rem;
            border: 1px solid #dee2e6;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            text-align: center;
        }

        .calendar-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 0.85rem;
            color: #6c757d;
        }

        .calendar-day {
            padding: 6px;
            border-radius: 8px;
            background: #fff;
            border: 1px solid #eee;
            min-height: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.9rem;
        }

        .calendar-day.empty {
            background: transparent;
            border: none;
        }

        .calendar-day.today {
            border-color: #0d6efd;
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .calendar-dots {
            display: flex;
            gap: 3px;
            margin-top: auto;
            flex-wrap: wrap;
            justify-content: center;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .dot-alpha {
            background-color: #198754;
        }

        /* Green */
        .dot-bravo {
            background-color: #795548;
        }

        /* Brown */
        .dot-charlie {
            background-color: #ffc107;
        }

        /* Yellow */
    </style>
</head>

<body>

    <nav class="navbar bg-white shadow-sm px-3">
        <a href="<?= base_url() ?>" class="navbar-brand fw-bold text-primary">
            <i class="bi bi-building-check"></i> Manajemen Ruangan
        </a>
        <?php if (!session()->get('logged_in')): ?>
            <a href="<?= base_url('login') ?>" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
        <?php else: ?>
            <form method="post" action="<?= base_url('logout') ?>" class="d-inline">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        <?php endif; ?>
    </nav>

    <main class="container py-3">
        <?= $this->renderSection('content') ?>
    </main>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>

</html>