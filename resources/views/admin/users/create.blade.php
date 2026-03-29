<x-layout>
    <h1 class="text-2xl font-bold mb-6">Создать пользователя</h1>

    @include('admin.users._form', [
        'user' => null,
        'action' => '/admin/users',
        'method' => 'POST'
    ])
</x-layout>