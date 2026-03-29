<a {{ $attributes->merge(['class' => 'card bg-neutral text-neutral-content w-full hover:shadow-lg transition-shadow']) }}>
    <div class="card-body">
        <h2 class="card-title">{{ $title ?? 'Без заголовка' }}</h2>
        <p class="text-sm">{{ Str::limit($description ?? $slot, 100) }}</p>
        <div class="card-actions justify-end">
            <span class="badge badge-outline">{{ $date ?? 'Дата не указана' }}</span>
        </div>
    </div>
</a>