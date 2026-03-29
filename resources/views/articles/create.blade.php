<x-layout>
    <h1 class="text-2xl font-bold mb-6">Создать статью</h1>

    <form method="POST" action="/articles" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="floating-label">
                <span>Заголовок</span>
                <input type="text" name="title" value="{{ old('title') }}" class="input input-bordered w-full" required>
            </label>
            <x-forms.error name="title" />
        </div>

        <div>
            <label class="floating-label">
                <span>Текст статьи</span>
                <textarea name="text" rows="6" class="textarea textarea-bordered w-full" required>{{ old('text') }}</textarea>
            </label>
            <x-forms.error name="text" />
        </div>

        <div>
            <label class="floating-label">
                <span>Краткое описание</span>
                <textarea name="description" rows="3" class="textarea textarea-bordered w-full">{{ old('description') }}</textarea>
            </label>
            <x-forms.error name="description" />
        </div>

        <div>
            <label class="floating-label">
                <span>Дата</span>
                <input type="date" name="date" value="{{ old('date') }}" class="input input-bordered w-full">
            </label>
            <x-forms.error name="date" />
        </div>

        <div>
            <label class="floating-label">
                <span>Изображение</span>
                <input type="file" name="image" accept="image/*" class="file-input file-input-bordered w-full">
            </label>
            <x-forms.error name="image" />
        </div>

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="/articles" class="btn">Отмена</a>
        </div>
    </form>
</x-layout>