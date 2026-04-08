<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SauroSoftware - Soluciones de software empresarial y soporte técnico profesional en Cochabamba, Bolivia.">

    <title>@yield('title', 'SauroSoftware - Innovación Tecnológica')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Estilos globales (único archivo) -->
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">

    @stack('styles')
</head>
<body>

    @include('components.header')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <!-- Scripts globales -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/forms.js') }}"></script>

    @stack('scripts')

</body>
</html>
