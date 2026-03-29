<x-layout>
    <div class="card bg-base-200 p-6">
        <h1 class="text-2xl font-bold mb-4">Демонстрация асинхронного обновления опыта</h1>

        <p class="mb-2">Текущий опыт пользователя (ID 1): <strong id="experience">{{ $user->experience }}</strong></p>

        <button id="updateBtn" class="btn btn-primary">Запустить обновление</button>

        <p id="status" class="mt-4"></p>
    </div>

    <script>
        document.getElementById('updateBtn').addEventListener('click', function() {
            fetch('/demo/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('status').innerText = data.message;
                // Через 6 секунд обновим страницу, чтобы увидеть новый опыт
                setTimeout(() => {
                    location.reload();
                }, 6000);
            })
            .catch(error => {
                console.error('Ошибка:', error);
            });
        });
    </script>
</x-layout>