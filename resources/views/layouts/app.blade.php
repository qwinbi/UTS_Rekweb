<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vielunaid - Travel & Wisata Jogja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- LOAD CUSTOM CSS VIELUNAID -->
    <link href="{{ asset('css/vielunaid.css') }}" rel="stylesheet">
</head>
<body class="vielunaid-body">
    @include('partials.navbar')
    
    <main class="py-4" style="padding-top: 100px !important;">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.vielunaid-navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.vielunaid-card, .vielunaid-stats-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('vielunaid-fade-in-up');
            });

            const buttons = document.querySelectorAll('.vielunaid-btn');
            buttons.forEach(button => {
                button.classList.add('vielunaid-hover-lift');
            });
        });
    </script>
</body>
</html>