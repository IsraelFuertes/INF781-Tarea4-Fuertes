<x-guest-layout>

    @if (session('status'))

    <div class="mb-4 text-sm text-green-600">

        {{ session('status') }}

    </div>

@endif

@if ($errors->has('bot'))

    <div class="mb-4 text-sm text-red-600">

        {{ $errors->first('bot') }}

    </div>

@endif

    <form method="POST" action="{{ route('contact.store') }}">

        @csrf

        <!-- TIME TRAP -->
        <input
            type="hidden"
            name="form_loaded_at"
            value="{{ time() }}">

        <!-- HONEYPOT -->
        <div
            style="position:absolute; left:-9999px;"
            aria-hidden="true">

            <label for="website">

                Website

            </label>

            <input
                type="text"
                name="website"
                id="website"
                tabindex="-1"
                autocomplete="off">

        </div>

        <!-- CAMPO INVISIBLE EXTRA -->
        <div class="hidden">

            <input
                type="text"
                name="nickname"
                autocomplete="off">

        </div>

        <!-- NAME -->
        <div>

            <x-input-label
                for="name"
                value="Nombre" />

            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                required />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2" />

        </div>

        <!-- EMAIL -->
        <div class="mt-4">

            <x-input-label
                for="email"
                value="Correo" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                required />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <!-- MESSAGE -->
        <div class="mt-4">

            <x-input-label
                for="message"
                value="Mensaje" />

            <textarea
                id="message"
                name="message"
                rows="5"
                class="block w-full border-gray-300 rounded-md shadow-sm"></textarea>

            <x-input-error
                :messages="$errors->get('message')"
                class="mt-2" />

        </div>

        <!-- BUTTON -->
        <x-primary-button class="mt-4">

            Enviar

        </x-primary-button>

    </form>

</x-guest-layout>