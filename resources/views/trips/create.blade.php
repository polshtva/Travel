@extends('layout.main')

@section('title')
    Новое путешествие - Travel Notes
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <!-- Заголовок -->
            <div class="bg-gradient-to-r from-amber-400 via-orange-500 to-amber-400 px-8 py-6">
                <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                    ✈️ Новое путешествие
                </h1>
                <p class="text-amber-100 mt-1">Запланируйте ваше следующее приключение</p>
            </div>

            <form method="POST" action="{{ route('trips.store') }}" class="p-8">
                @csrf

                <!-- Основная информация -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📋 Основная информация
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Название путешествия *</label>
                            <input type="text" name="title" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                   placeholder="Например: Летний отпуск в Европе">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Направление *</label>
                            <input type="text" name="destination" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                   placeholder="Куда едем?">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Страна *</label>
                            <input type="text" name="country" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                   placeholder="Страна">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Город *</label>
                            <input type="text" name="city" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                   placeholder="Город">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Дата начала *</label>
                            <input type="date" name="start_date" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Дата окончания *</label>
                            <input type="date" name="end_date" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Категория *</label>
                            <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                                <option value="relax">🏖️ Отдых и релакс</option>
                                <option value="adventure">⛰️ Приключения</option>
                                <option value="business">💼 Бизнес поездка</option>
                                <option value="romance">💕 Романтическое</option>
                                <option value="family">👨‍👩‍👧‍👦 Семейное</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Бюджет (опционально)</label>
                            <input type="text" name="budget"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                   placeholder="Например: 1000$">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-gray-700 font-medium mb-2">Где остановимся?</label>
                            <input type="text" name="accommodation"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                   placeholder="Отель, хостел, Airbnb...">
                        </div>
                    </div>
                </div>

                <!-- Что посмотреть -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📍 Что хотим посмотреть
                    </h2>
                    <div id="placesList">
                        <div class="place-item flex gap-3 mb-3">
                            <input type="text" name="places_to_visit[]"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                   placeholder="Название места">
                            <button type="button" onclick="removePlace(this)" class="text-red-500 hover:text-red-700">❌</button>
                        </div>
                    </div>
                    <button type="button" onclick="addPlace()"
                            class="mt-2 text-amber-600 hover:text-amber-700 text-sm flex items-center gap-1">
                        ➕ Добавить место
                    </button>
                </div>

                <!-- Что взять -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        🎒 Что взять с собой
                    </h2>
                    <div id="packingList">
                        <div class="packing-item flex gap-3 mb-3">
                            <input type="text" name="packing_list[]"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                   placeholder="Название вещи">
                            <button type="button" onclick="removePackingItem(this)" class="text-red-500 hover:text-red-700">❌</button>
                        </div>
                    </div>
                    <button type="button" onclick="addPackingItem()"
                            class="mt-2 text-amber-600 hover:text-amber-700 text-sm flex items-center gap-1">
                        ➕ Добавить вещь
                    </button>
                </div>

                <!-- Описание и заметки -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📝 Описание и планы
                    </h2>
                    <textarea name="description" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                              placeholder="Расскажите о ваших планах, маршруте, что хотите посетить..."></textarea>
                </div>

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📔 Дополнительные заметки
                    </h2>
                    <textarea name="notes" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                              placeholder="Любые другие заметки, идеи, напоминания..."></textarea>
                </div>

                <!-- Кнопки -->
                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all font-bold">
                        ✨ Создать путешествие
                    </button>
                    <a href="{{ route('dashboard') }}"
                       class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-all font-bold text-center">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addPlace() {
    const container = document.getElementById('placesList');
    const div = document.createElement('div');
    div.className = 'place-item flex gap-3 mb-3';
    div.innerHTML = `
        <input type="text" name="places_to_visit[]"
               class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
               placeholder="Название места">
        <button type="button" onclick="removePlace(this)" class="text-red-500 hover:text-red-700">❌</button>
    `;
    container.appendChild(div);
}

function removePlace(button) {
    button.parentElement.remove();
}

function addPackingItem() {
    const container = document.getElementById('packingList');
    const div = document.createElement('div');
    div.className = 'packing-item flex gap-3 mb-3';
    div.innerHTML = `
        <input type="text" name="packing_list[]"
               class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
               placeholder="Название вещи">
        <button type="button" onclick="removePackingItem(this)" class="text-red-500 hover:text-red-700">❌</button>
    `;
    container.appendChild(div);
}

function removePackingItem(button) {
    button.parentElement.remove();
}
</script>
@endsection
