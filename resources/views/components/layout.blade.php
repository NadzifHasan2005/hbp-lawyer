<!-- components/layout.blade.php -->
<html lang="id">
    <head>
        <title>HBP Lawyer Profile</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <nav>
            <div class="nav-brand">
                <p >HBP<span class="nav-brand-highlight">.</span></p>
            </div>
            <div class="nav-link">
                <a class="nav-link-home" href="{{ route('home') }}">Home</a>
                <a href="{{ route('services') }}">Services</a>
                <a  href="{{ route('about') }}">About</a>
                <a  href="{{ route('team') }}">Team</a>
                <a  href="{{ route('client') }}">Client</a>
                <a  href="{{ route('contact') }}">Contact</a>
            </div>
        </nav>
        <main>
            {{ $slot }} 
        </main>
        <footer>...</footer>
    </body>
</html>