<x-layout>
    <h1 class="text-2xl font-bold mb-6">Редактировать статью: {{ $article->title }}</h1>

    <form method="POST" action="/articles/{{ $article->id }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="floating-label">
                <span>Заголовок</span>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" class="input input-bordered w-full" required>
            </label>
            <x-forms.error name="title" />
        </div>

        <div>
            <label class="floating-label">
                <span>Текст статьи</span>
                <textarea name="text" rows="6" class="textarea textarea-bordered w-full" required>{{ old('text', $article->text) }}</textarea>
            </label>
            <x-forms.error name="text" />
        </div>

        <div>
            <label class="floating-label">
                <span>Краткое описание</span>
                <textarea name="description" rows="3" class="textarea textarea-bordered w-full">{{ old('description', $article->description) }}</textarea>
            </label>
            <x-forms.error name="description" />
        </div>

        <div>
            <label class="floating-label">
                <span>Дата</span>
                <input type="date" name="date" value="{{ old('date', optional($article->date)->format('Y-m-d')) }}" class="input input-bordered w-full">
            </label>
            <x-forms.error name="date" />
        </div>

        <div>
            <label class="floating-label">
                <span>Изображение</span>
                <input type="file" name="image" accept="image/*" class="file-input file-input-bordered w-full">
            </label>
            @if($article->image)
                <p class="text-sm mt-1">Текущее изображение: <a href="{{ Storage::url($article->image) }}" target="_blank">просмотр</a></p>
            @endif
            <x-forms.error name="image" />
        </div>

        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="/articles" class="btn">Отмена</a>

            <button type="submit" form="delete-form" class="btn btn-error">Удалить</button>
        </div>
    </form>

    <form id="delete-form" method="POST" action="/articles/{{ $article->id }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</x-layout>