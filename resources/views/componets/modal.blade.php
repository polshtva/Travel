<!-- Модальное окно подтверждения выхода -->
<div id="logoutModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4 transition-all duration-300">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <!-- Заголовок -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-t-2xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center text-2xl">
                    🚪
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Выход из системы</h3>
                    <p class="text-red-100 text-sm">Пожалуйста, подтвердите действие</p>
                </div>
            </div>
        </div>

        <!-- Тело -->
        <div class="p-6">
            <div class="bg-amber-50 rounded-xl p-4 mb-6 border border-amber-200">
                <div class="flex gap-3">
                    <div class="text-3xl">⚠️</div>
                    <div>
                        <p class="text-gray-700 font-medium mb-1">Вы собираетесь выйти из аккаунта</p>
                        <p class="text-sm text-gray-500">Все несохраненные изменения будут потеряны.</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button onclick="closeLogoutModal()"
                        class="flex-1 px-4 py-2.5 border-2 border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all font-medium">
                    ❌ Отмена
                </button>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full px-4 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl hover:from-red-600 hover:to-red-700 transition-all font-medium shadow-md group">
                        <span class="flex items-center justify-center gap-2 group-hover:gap-3 transition-all">
                            🚪 Выйти
                        </span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Подсказка -->
        <div class="p-4 bg-gray-50 rounded-b-2xl text-center">
            <p class="text-xs text-gray-400">
                ✨ Вы всегда сможете войти снова в любой момент
            </p>
        </div>
    </div>
</div>

<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes modalFadeOut {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(0.95);
        }
    }

    .animate-slide-down {
        animation: slideDown 0.3s ease-out;
    }

    /* Стили для скролла */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #f59e0b, #f97316);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #d97706, #ea580c);
    }

    /* Анимация для модального окна */
    .modal-content {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
