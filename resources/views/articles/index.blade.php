<x-layout>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Статьи</h1>
        <a href="/articles/create" class="btn btn-primary">Новая статья</a>
    </div>

    @if($articles->count())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($articles as $article)
                <x-article-card href="/articles/{{ $article->id }}" 
                                title="{{ $article->title }}"
                                description="{{ $article->description }}"
                                date="{{ $article->date ? $article->date->format('d.m.Y') : 'Нет даты' }}">
                    {{ $article->text }}
                </x-article-card>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">Статей пока нет. Создайте первую!</div>
    @endif
</x-layout>