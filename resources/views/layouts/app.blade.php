<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TMS TRAX')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-red: #D32F2F;
            --primary-red-dark: #B71C1C;
            --primary-red-light: #EF5350;
            --primary-blue: #1565C0;
            --primary-blue-dark: #0D47A1;
            --primary-blue-light: #1E88E5;
            --bg-dark: #0A1628;
            --bg-card: #FFFFFF;
            --text-primary: #1A1A2E;
            --text-secondary: #6B7280;
            --text-light: #FFFFFF;
            --border-color: #E5E7EB;
            --error-bg: #FEF2F2;
            --error-border: #FECACA;
            --error-text: #DC2626;
            --success-green: #10B981;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3F4F6;
            color: var(--text-primary);
            min-height: 100vh;
        }

        @yield('styles')
    </style>
    @stack('head')
</head>
<body>
    @yield('content')

    @stack('scripts')
</body>
</html>
