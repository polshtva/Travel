@extends('layout.main')

@section('title')
    {{ $album->title }} - Travel Notes
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Информация об альбоме -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-8">
            <div class="relative h-64 bg-gradient-to-r from-amber-400 to-orange-500">
                <div class="absolute inset-0 bg-black/40"></div>
                <img src="{{ $album->cover_url }}"
                     alt="{{ $album->title }}"
                     class="w-full h-full object-cover">
                <div class="absolute bottom-0 left-0 right-0 p-8 text-white bg-gradient-to-t from-black/70 to-transparent">
                    <h1 class="text-3xl font-bold mb-2">{{ $album->title }}</h1>
                    @if($album->location)
                        <p class="text-white/90 flex items-center gap-2">
                            📍 {{ $album->location }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="p-8">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex-1">
                        @if($album->description)
                            <p class="text-gray-600">{{ $album->description }}</p>
                        @endif
                        <div class="flex gap-4 mt-3 text-sm text-gray-500">
                            @if($album->trip)
                                <a href="{{ route('trips.show', $album->trip) }}" class="hover:text-amber-600">
                                    ✈️ Связано с: {{ $album->trip->title }}
                                </a>
                            @endif
                            @if($album->date_taken)
                                <span>📅 {{ $album->date_taken->format('d.m.Y') }}</span>
                            @endif
                            <span>📸 {{ $album->photos_count }} фото</span>
                        </div>
                    </div>
                    @if($album->user_id == Auth::id())
                        <div class="flex gap-2">
                            <a href="{{ route('albums.edit', $album) }}"
                               class="px-4 py-2 bg-amber-500 text-white rounded-xl hover:bg-amber-600 transition-all">
                                ✏️ Редактировать
                            </a>
                            <button onclick="confirmDelete()"
                                    class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-all">
                                🗑️ Удалить
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Загрузка фото -->
                @if($album->user_id == Auth::id())
                <div class="mb-8 p-6 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-300 hover:border-amber-400 transition-all">
                    <div class="text-center">
                        <div class="text-4xl mb-2">📸</div>
                        <p class="text-gray-600 mb-3">Перетащите фотографии сюда или нажмите для выбора</p>
                        <input type="file" id="photoUpload" multiple accept="image/*" class="hidden">
                        <button onclick="document.getElementById('photoUpload').click()"
                                class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all">
                            Выбрать фото
                        </button>
                        <p class="text-xs text-gray-400 mt-2">Максимальный размер: 5MB. Поддерживаются: JPG, PNG, GIF</p>
                    </div>
                </div>
                @endif

                <!-- Галерея фото -->
                <div id="gallery" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($album->photos as $photo)
                        <div class="photo-item relative group" data-id="{{ $photo->id }}">
                            <img src="{{ $photo->thumbnail_url }}"
                                 alt="{{ $photo->title }}"
                                 class="w-full h-48 object-cover rounded-xl cursor-pointer hover:opacity-90 transition-all"
                                 onclick="openLightbox({{ $loop->index }})">
                            @if($album->user_id == Auth::id())
                                <button onclick="deletePhoto({{ $photo->id }})"
                                        class="absolute top-2 right-2 bg-red-500 text-white p-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-all hover:bg-red-600">
                                    🗑️
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if($album->photos->count() == 0)
                    <div class="text-center py-12">
                        <div class="text-6xl mb-4">🖼️</div>
                        <p class="text-gray-500">В этом альбоме пока нет фотографий</p>
                        @if($album->user_id == Auth::id())
                            <p class="text-gray-400 text-sm mt-2">Загрузите первые фото, чтобы заполнить альбом</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Лайтбокс -->
<div id="lightbox" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center">
    <div class="relative max-w-6xl w-full mx-4">
        <button onclick="closeLightbox()"
                class="absolute -top-12 right-0 text-white text-2xl hover:text-gray-300">
            ✕
        </button>
        <img id="lightboxImage" src="" alt="" class="w-full rounded-lg">
        <div id="lightboxCaption" class="absolute bottom-0 left-0 right-0 bg-black/70 text-white p-4 rounded-b-lg">
        </div>
        <button onclick="prevPhoto()" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white text-3xl hover:text-gray-300">
            ◀
        </button>
        <button onclick="nextPhoto()" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white text-3xl hover:text-gray-300">
            ▶
        </button>
    </div>
</div>

<form id="deleteForm" method="POST" action="{{ route('albums.destroy', $album) }}" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
let currentPhotos = @json($album->photos);
let currentIndex = 0;

// Загрузка фото
document.getElementById('photoUpload').addEventListener('change', function(e) {
    const files = e.target.files;
    const formData = new FormData();

    for (let i = 0; i < files.length; i++) {
        formData.append('photos[]', files[i]);
    }

    fetch('{{ route("photos.store", $album) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ошибка при загрузке фото');
    });
});

// Удаление фото
function deletePhoto(photoId) {
    if (confirm('Удалить это фото?')) {
        fetch(`/photos/${photoId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}

// Лайтбокс
function openLightbox(index) {
    currentIndex = index;
    const photo = currentPhotos[currentIndex];
    document.getElementById('lightboxImage').src = photo.image_url;
    document.getElementById('lightboxCaption').innerHTML = photo.title || '';
    document.getElementById('lightbox').classList.remove('hidden');
    document.getElementById('lightbox').classList.add('flex');
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('flex');
    document.getElementById('lightbox').classList.add('hidden');
}

function prevPhoto() {
    if (currentIndex > 0) {
        openLightbox(currentIndex - 1);
    }
}

function nextPhoto() {
    if (currentIndex < currentPhotos.length - 1) {
        openLightbox(currentIndex + 1);
    }
}

function confirmDelete() {
    if (confirm('Вы уверены, что хотите удалить этот альбом? Все фото будут удалены безвозвратно.')) {
        document.getElementById('deleteForm').submit();
    }
}

// Закрытие лайтбокса по Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
    if (e.key === 'ArrowLeft') {
        prevPhoto();
    }
    if (e.key === 'ArrowRight') {
        nextPhoto();
    }
});
</script>
@endsection
