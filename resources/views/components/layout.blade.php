@props(['title'])

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <header>
        <x-button variant="secondary" type="link" label="Home">
            Home
        </x-button>

        <x-button variant="secondary" type="link" label="Projects">
            Projects
        </x-button>

        <x-button variant="secondary" type="link" label="About">
            Projects
        </x-button>
    </header>

    {{ $slot }}

    <footer>
        Footer
    </footer>
</body>
</html>
