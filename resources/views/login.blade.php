<x-layout title="Login" header="no">

    <div class="grid place-items-center min-h-screen">
        <x-card title="Login">
            <x-slot:image>
                <img src="https://images.pexels.com/photos/20487289/pexels-photo-20487289.jpeg" alt="Old Computer">
            </x-slot:image>
            <form method="POST" action="{{ route('login.attempt') }}" class="block">
                @csrf
               <div>
                   <x-textinput label="User" type="text" name="email" value="{{ app()->isProduction() ? '' : 'admin@admin' }}" hello="world"/>
                   <x-textinput label="Password" type="password" name="password" value="{{ app()->isProduction() ? '' : 'admin' }}"/>
                   <x-button variant="secondary" type="submit">Submit</x-button>
                   <br>
                   <x-error name="email"/>
                   <x-error name="credential"/>
               </div>
            </form>
        </x-card>
    </div>

</x-layout>
