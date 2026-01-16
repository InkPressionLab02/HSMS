<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'STORE HSMS'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --sidebar-bg: #f6a800;
            --sidebar-width: 260px;
            --color-primary: #f6a800;
            --text-dark: #333;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            /* Ukuran font standar semua halaman */
            color: var(--text-dark);
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--color-primary);
            color: white;
            z-index: 1000;
            padding-top: 20px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            min-height: 100vh;
        }

        /* Style Link Sidebar */
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 12px 20px;
            font-size: 13px;
            /* Ukuran font menu seragam */
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(0, 0, 0, 0.1);
            color: white;
            border-left: 4px solid white;
        }

        .nav-header {
            color: rgba(255, 255, 255, 0.6);
            font-size: 11px;
            font-weight: 700;
            padding: 20px 20px 5px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>