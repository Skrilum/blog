<x-layout mainClass="max-w-3xl mx-auto mt-6 p-2">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Пользователи</h1>
        <a href="/admin/users/create" class="btn btn-primary">Создать пользователя</a>
    </div>

    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Никнейм</th>
                    <th>Роль</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->nickname ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $user->role === 'admin' ? 'error' : ($user->role === 'moderator' ? 'warning' : 'info') }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td>
                        <a href="/admin/users/{{ $user->id }}/edit" class="btn btn-sm btn-ghost">Редактировать</a>
                        <form method="POST" action="/admin/users/{{ $user->id }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error" onclick="return confirm('Удалить пользователя?')">Удалить</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>