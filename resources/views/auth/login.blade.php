<x-layout>
    <form action="/login" method="POST">
        @csrf

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">Вход</legend>

            <label class="label" for="email">Email</label>
            <input class="input" type="email" name="email" placeholder="Ваш Email" value="{{ old('email') }}" required />
            <x-forms.error name="email" />

            <label class="label">Пароль</label>
            <input type="password" class="input" name="password" placeholder="Пароль" required />
            <x-forms.error name="password" />

            <button class="btn btn-neutral mt-4">Войти</button>
        </fieldset>
    </form>
</x-layout>