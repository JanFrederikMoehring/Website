@props(['title', 'header' => 'yes'])

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ html_entity_decode($title, ENT_QUOTES, 'UTF-8') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>

    @if($header !== 'no')
        <header class="my-4">
            <x-button variant="secondary" type="link" id="abc" href="{{ route('index') }}">
                Home
            </x-button>

            <x-button variant="secondary" type="link" href="{{ route('jan-frederik') }}">
                Jan-Frederik
            </x-button>

            <x-button variant="secondary" type="link" href="{{ route('gallery.overview') }}">
                Gallery
            </x-button>

            <form method="POST" action="{{ route('logout') }}" class="fixed top-1 right-4">
                @csrf
                <x-button variant="secondary" type="submit">
                    Logout
                </x-button>
            </form>
        </header>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="fixed bottom-0 left-0 m-3 bg-white rounded-full p-1">
        © 2026 JFM
    </footer>
</body>
</html>
