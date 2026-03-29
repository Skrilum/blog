<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="floating-label">
            <span>Имя (логин)</span>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="input input-bordered w-full" required>
        </label>
        <x-forms.error name="name" />
    </div>

    <div>
        <label class="floating-label">
            <span>Email</span>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="input input-bordered w-full" required>
        </label>
        <x-forms.error name="email" />
    </div>

    <div>
        <label class="floating-label">
            <span>Пароль {{ $method === 'POST' ? '' : '(оставьте пустым, чтобы не менять)' }}</span>
            <input type="password" name="password" class="input input-bordered w-full" {{ $method === 'POST' ? 'required' : '' }}>
        </label>
        <x-forms.error name="password" />
    </div>

    <div>
        <label class="floating-label">
            <span>Никнейм</span>
            <input type="text" name="nickname" value="{{ old('nickname', $user->nickname ?? '') }}" class="input input-bordered w-full">
        </label>
        <x-forms.error name="nickname" />
    </div>

    <div>
        <label class="floating-label">
            <span>Имя</span>
            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name ?? '') }}" class="input input-bordered w-full">
        </label>
        <x-forms.error name="first_name" />
    </div>

    <div>
        <label class="floating-label">
            <span>Фамилия</span>
            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" class="input input-bordered w-full">
        </label>
        <x-forms.error name="last_name" />
    </div>

    <div>
        <label class="floating-label">
            <span>Телефон</span>
            <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="input input-bordered w-full">
        </label>
        <x-forms.error name="phone" />
    </div>

    <div>
        <label class="floating-label">
            <span>Аватар</span>
            <input type="file" name="avatar" accept="image/*" class="file-input file-input-bordered w-full">
        </label>
        @if($user && $user->avatar)
            <p class="text-sm mt-1">Текущий аватар: <a href="{{ Storage::url($user->avatar) }}" target="_blank">просмотр</a></p>
        @endif
        <x-forms.error name="avatar" />
    </div>

    <div>
        <label class="label">Пол</label>
        <div class="flex gap-4">
            <label class="flex items-center gap-2">
                <input type="radio" name="gender" value="male" class="radio" @checked(old('gender', $user->gender ?? '') === 'male')>
                Мужской
            </label>
            <label class="flex items-center gap-2">
                <input type="radio" name="gender" value="female" class="radio" @checked(old('gender', $user->gender ?? '') === 'female')>
                Женский
            </label>
            <label class="flex items-center gap-2">
                <input type="radio" name="gender" value="other" class="radio" @checked(old('gender', $user->gender ?? '') === 'other')>
                Другой
            </label>
        </div>
        <x-forms.error name="gender" />
    </div>

    <div>
        <label class="floating-label">
            <span>Роль</span>
            <select name="role" class="select select-bordered w-full" required>
                <option value="user" @selected(old('role', $user->role ?? '') === 'user')>Пользователь</option>
                <option value="moderator" @selected(old('role', $user->role ?? '') === 'moderator')>Модератор</option>
                <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Админ</option>
            </select>
        </label>
        <x-forms.error name="role" />
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $method === 'POST' ? 'Создать' : 'Обновить' }}</button>
        <a href="/admin/users" class="btn">Отмена</a>
    </div>
</form>