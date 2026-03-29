<x-layout>
    <div class="card bg-base-200 shadow-xl">
        @if($article->image)
            <figure class="px-10 pt-10">
                <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}" class="rounded-xl max-h-96 object-cover">
            </figure>
        @endif

        <div class="card-body">
            <h1 class="card-title text-3xl">{{ $article->title }}</h1>

            <div class="flex gap-2 text-sm opacity-70 mb-4">
                <span>Дата: {{ $article->date ? $article->date->format('d.m.Y') : 'не указана' }}</span>
                <span>Авторы:
                    @foreach($article->users as $author)
                        <span class="badge badge-outline">{{ $author->name }}</span>
                    @endforeach
                </span>
            </div>

            <div class="prose max-w-none">
                <p>{{ $article->description }}</p>
                <hr class="my-4">
                <p>{{ $article->text }}</p>
            </div>

            <div class="card-actions justify-end mt-6">
                @can('update', $article)
                    <a href="/articles/{{ $article->id }}/edit" class="btn btn-primary">Редактировать</a>
                @endcan
                <a href="/articles" class="btn">К списку</a>
            </div>
        </div>
    </div>
</x-layout>