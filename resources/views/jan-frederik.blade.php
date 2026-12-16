<x-layout title="Jan-Frederik">
    <h1 class="m-4 text-xl font-serif font-bold">Welcome on my Website</h1>

    <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-20 gap-y-10 flex justify-self-center">
        <x-card title="Indien">
            <x-slot:image>
                <img src="https://images.pexels.com/photos/35095113/pexels-photo-35095113.jpeg" alt="">
            </x-slot:image>
            Eine U-Bahn Station in Indien
        </x-card>

        <x-card title="Schweiz">
            <x-slot:image>
                <img src="https://images.pexels.com/photos/39876037/pexels-photo-39876037.jpeg" alt="">
            </x-slot:image>
            Die Alpen im Morgen
        </x-card>

        <x-card title="Italien">
            <x-slot:image>
                <img src="https://images.pexels.com/photos/33244026/pexels-photo-33244026.jpeg" alt="">
            </x-slot:image>
            Die Sonne über dem Mittelmeer
        </x-card>

        <x-card title="Deutschland">
            <x-slot:image>
                <img src="https://images.pexels.com/photos/19738404/pexels-photo-19738404.jpeg" alt="">
            </x-slot:image>
            Blick im Herbst auf die Nordsee
        </x-card>
    </div>

</x-layout>
