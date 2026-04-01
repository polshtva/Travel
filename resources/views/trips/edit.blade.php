@extends('layout.main')

@section('title')
    Редактирование путешествия - {{ $trip->title }}
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-amber-400 via-orange-500 to-amber-400 px-8 py-6">
                <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                    ✏️ Редактирование путешествия
                </h1>
                <p class="text-amber-100 mt-1">Измените детали вашего приключения</p>
            </div>

            <form method="POST" action="{{ route('trips.update', $trip) }}" class="p-8">
                @csrf
                @method('PUT')

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📋 Основная информация
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Название путешествия *</label>
                            <input type="text" name="title" required
                                   value="{{ old('title', $trip->title) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Направление *</label>
                            <input type="text" name="destination" required
                                   value="{{ old('destination', $trip->destination) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            @error('destination')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Страна *</label>
                            <input type="text" name="country" required
                                   value="{{ old('country', $trip->country) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            @error('country')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Город *</label>
                            <input type="text" name="city" required
                                   value="{{ old('city', $trip->city) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Дата начала *</label>
                            <input type="date" name="start_date" required
                                   value="{{ old('start_date', $trip->start_date->format('Y-m-d')) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            @error('start_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Дата окончания *</label>
                            <input type="date" name="end_date" required
                                   value="{{ old('end_date', $trip->end_date->format('Y-m-d')) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            @error('end_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Категория *</label>
                            <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                                <option value="relax" {{ old('category', $trip->category) == 'relax' ? 'selected' : '' }}>🏖️ Отдых и релакс</option>
                                <option value="adventure" {{ old('category', $trip->category) == 'adventure' ? 'selected' : '' }}>⛰️ Приключения</option>
                                <option value="business" {{ old('category', $trip->category) == 'business' ? 'selected' : '' }}>💼 Бизнес поездка</option>
                                <option value="romance" {{ old('category', $trip->category) == 'romance' ? 'selected' : '' }}>💕 Романтическое</option>
                                <option value="family" {{ old('category', $trip->category) == 'family' ? 'selected' : '' }}>👨‍👩‍👧‍👦 Семейное</option>
                            </select>
                            @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Статус *</label>
                            <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                                <option value="planning" {{ old('status', $trip->status) == 'planning' ? 'selected' : '' }}>📅 Планируется</option>
                                <option value="active" {{ old('status', $trip->status) == 'active' ? 'selected' : '' }}>🚀 В пути</option>
                                <option value="completed" {{ old('status', $trip->status) == 'completed' ? 'selected' : '' }}>✅ Завершено</option>
                                <option value="cancelled" {{ old('status', $trip->status) == 'cancelled' ? 'selected' : '' }}>❌ Отменено</option>
                            </select>
                            @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Бюджет (опционально)</label>
                            <input type="text" name="budget"
                                   value="{{ old('budget', $trip->budget) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                            @error('budget')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Где остановимся?</label>
                            <input type="text" name="accommodation"
                                   value="{{ old('accommodation', $trip->accommodation) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                            @error('accommodation')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📍 Что хотим посмотреть
                    </h2>
                    <div id="placesList">
                        @php
                            $places = old('places_to_visit', $trip->places_array);
                        @endphp

                        @if(count($places) > 0)
                            @foreach($places as $place)
                                <div class="place-item flex gap-3 mb-3">
                                    <input type="text" name="places_to_visit[]"
                                           value="{{ $place }}"
                                           class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                           placeholder="Название места">
                                    <button type="button" onclick="removePlace(this)" class="text-red-500 hover:text-red-700">❌</button>
                                </div>
                            @endforeach
                        @else
                            <div class="place-item flex gap-3 mb-3">
                                <input type="text" name="places_to_visit[]"
                                       class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                       placeholder="Название места">
                                <button type="button" onclick="removePlace(this)" class="text-red-500 hover:text-red-700">❌</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" onclick="addPlace()"
                            class="mt-2 text-amber-600 hover:text-amber-700 text-sm flex items-center gap-1">
                        ➕ Добавить место
                    </button>
                </div>

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        🎒 Что взять с собой
                    </h2>
                    <div id="packingList">
                        @php
                            $packing = old('packing_list', $trip->packing_array);
                        @endphp

                        @if(count($packing) > 0)
                            @foreach($packing as $item)
                                <div class="packing-item flex gap-3 mb-3">
                                    <input type="text" name="packing_list[]"
                                           value="{{ $item }}"
                                           class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                           placeholder="Название вещи">
                                    <button type="button" onclick="removePackingItem(this)" class="text-red-500 hover:text-red-700">❌</button>
                                </div>
                            @endforeach
                        @else
                            <div class="packing-item flex gap-3 mb-3">
                                <input type="text" name="packing_list[]"
                                       class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                                       placeholder="Название вещи">
                                <button type="button" onclick="removePackingItem(this)" class="text-red-500 hover:text-red-700">❌</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" onclick="addPackingItem()"
                            class="mt-2 text-amber-600 hover:text-amber-700 text-sm flex items-center gap-1">
                        ➕ Добавить вещь
                    </button>
                </div>

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📝 Описание и планы
                    </h2>
                    <textarea name="description" rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                              placeholder="Расскажите о ваших планах, маршруте, что хотите посетить...">{{ old('description', $trip->description) }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📔 Дополнительные заметки
                    </h2>
                    <textarea name="notes" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                              placeholder="Любые другие заметки, идеи, напоминания...">{{ old('notes', $trip->notes) }}</textarea>
                    @error('notes')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all font-bold">
                        💾 Сохранить изменения
                    </button>
                    <a href="{{ route('trips.show', $trip) }}"
                       class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-all font-bold text-center">
                        Отмена
                    </a>
                    <button type="button"
                            onclick="confirmDelete()"
                            class="px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-all font-bold">
                        🗑️ Удалить
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" action="{{ route('trips.destroy', $trip) }}" class="hidden">
    @csrf
    @method('DELETE')
</form>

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

function confirmDelete() {
    if (confirm('Вы уверены, что хотите удалить это путешествие? Это действие нельзя отменить.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endsection
