@props(['title', 'header' => 'yes'])

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ html_entity_decode($title, ENT_QUOTES, 'UTF-8') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen w-full">

    @if($header !== 'no')
        <header class="grid grid-cols-4 gap-2 max-w-100 p-2">
            <x-button variant="secondary" type="link" href="{{ route('index') }}">
                Home
            </x-button>

            <x-button variant="secondary" type="link" href="{{ route('jan-frederik') }}">
                JF
            </x-button>

            <x-button variant="secondary" type="link" href="{{ route('gallery.overview') }}">
                Gallery
            </x-button>

            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                @csrf
            </form>

            <x-button variant="secondary" type="submit" form="logout-form">
                Logout
            </x-button>

        </header>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="fixed bottom-0 left-0 p-3 bg-white rounded-full p-1">
        © 2026 JFM
    </footer>
</body>
</html>
