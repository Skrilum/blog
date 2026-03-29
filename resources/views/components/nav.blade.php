@php
    $user = auth()->user();
@endphp

<div class="navbar bg-base-200">
    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                </svg>
            </div>
            <ul tabindex="-1" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                <li><a href="/articles">Статьи</a></li>
                <li><a href="/articles/create">Новая статья</a></li>
                @if($user && $user->role === 'admin')
                    <li><a href="/admin/users">Управление пользователями</a></li>
                @endif
            </ul>
        </div>
        <a href="/articles" class="btn btn-ghost text-xl">Блог</a>
    </div>
    <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal px-1">
            <li><a href="/articles">Статьи</a></li>
            <li><a href="/articles/create">Новая статья</a></li>
            @if($user && $user->role === 'admin')
                <li><a href="/admin/users">Управление пользователями</a></li>
            @endif
        </ul>
    </div>
    <div class="navbar-end space-x-2">
        @guest
            <a href="/register" class="btn btn-primary">Регистрация</a>
            <a href="/login" class="btn btn-secondary">Вход</a>
        @endguest

        @auth
            <span class="text-sm mr-2">{{ $user->name }}</span>
            <form method="POST" action="/logout">
                @csrf
                @method('DELETE')
                <button class="btn btn-ghost">Выйти</button>
            </form>
        @endauth
    </div>
</div>