<x-layout>
    <h1 class="text-2xl font-bold mb-6">Редактировать пользователя: {{ $user->name }}</h1>

    @include('admin.users._form', [
        'user' => $user,
        'action' => '/admin/users/' . $user->id,
        'method' => 'PATCH'
    ])
</x-layout>