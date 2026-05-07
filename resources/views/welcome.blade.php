<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mailflow - Smart Mail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #f0fdfa 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(5, 150, 105, 0.06);
        }

        .email-item {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .email-item:hover {
            transform: translateX(4px);
        }

        /* Модальное окно через :target */
        #compose-modal {
            display: none;
            position: fixed;
            bottom: 0;
            right: 2rem;
            width: 520px;
            background: white;
            border-radius: 1.5rem 1.5rem 0 0;
            box-shadow: 0 25px 50px -12px rgba(5, 150, 105, 0.25);
            z-index: 100;
            overflow: hidden;
            border: 1px solid #f3f4f6;
        }

        #compose-modal:target {
            display: block;
        }

        /* Оверлей для модального окна (чистый CSS) */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(4px);
            z-index: 99;
        }

        #compose-modal:target ~ .modal-overlay {
            display: block;
        }
    </style>
</head>
<body class="h-full flex flex-col overflow-hidden text-sm">

    {{-- Гостевой оверлей (только если не авторизован) --}}
    @guest
    <div id="auth-overlay" class="fixed inset-0 bg-gradient-to-br from-emerald-50 via-white to-teal-50 backdrop-blur-sm z-[200] flex items-center justify-center">
        <div class="bg-white w-full max-w-md p-8 rounded-3xl shadow-2xl shadow-emerald-100/50 relative overflow-hidden border border-emerald-50">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 via-green-500 to-teal-500"></div>
            <div class="absolute -top-20 -right-20 w-40 h-40 bg-emerald-100 rounded-full opacity-50 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 w-40 h-40 bg-green-100 rounded-full opacity-50 blur-3xl"></div>
            
            {{-- Переключение между формами через серверный флаг ?register --}}
            @if(request()->has('register'))
                {{-- Форма регистрации --}}
                <div id="register-form" class="relative">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-emerald-200">
                            <span class="material-icons-outlined text-white text-3xl">person_add</span>
                        </div>
                        <h2 class="text-3xl font-black text-gray-900 mb-2">Присоединяйтесь</h2>
                        <p class="text-gray-500">Создайте новый аккаунт</p>
                    </div>
                    
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-gray-600 mb-1.5 block">Ваше имя</label>
                                <div class="relative">
                                    <span class="material-icons-outlined absolute left-4 top-3.5 text-gray-400 text-xl">person</span>
                                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Иван Петров" required
                                           class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-100 focus:border-emerald-500 focus:bg-white rounded-xl outline-none transition-all duration-200 text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-600 mb-1.5 block">Email</label>
                                <div class="relative">
                                    <span class="material-icons-outlined absolute left-4 top-3.5 text-gray-400 text-xl">alternate_email</span>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required
                                           class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-100 focus:border-emerald-500 focus:bg-white rounded-xl outline-none transition-all duration-200 text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-600 mb-1.5 block">Пароль</label>
                                <div class="relative">
                                    <span class="material-icons-outlined absolute left-4 top-3.5 text-gray-400 text-xl">lock</span>
                                    <input type="password" name="password" placeholder="••••••••" required
                                           class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-100 focus:border-emerald-500 focus:bg-white rounded-xl outline-none transition-all duration-200 text-gray-700">
                                </div>
                            </div>
                            <button type="submit"
                                    class="w-full py-4 bg-gradient-to-r from-emerald-600 to-green-600 text-white font-bold rounded-xl hover:shadow-lg hover:shadow-emerald-200 transform hover:-translate-y-0.5 transition-all duration-200">
                                Создать аккаунт
                            </button>
                        </div>
                    </form>
                    
                    <p class="text-center mt-6 text-gray-500">
                        Уже есть аккаунт? 
                        <a href="{{ url()->current() }}" class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">Войти</a>
                    </p>
                </div>
            @else
                {{-- Форма входа --}}
                <div id="login-form" class="relative">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-emerald-200">
                            <span class="material-icons-outlined text-white text-3xl">rocket_launch</span>
                        </div>
                        <h2 class="text-3xl font-black text-gray-900 mb-2">С возвращением</h2>
                        <p class="text-gray-500">Войдите в свой аккаунт</p>
                    </div>
                    
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-gray-600 mb-1.5 block">Email</label>
                                <div class="relative">
                                    <span class="material-icons-outlined absolute left-4 top-3.5 text-gray-400 text-xl">alternate_email</span>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required
                                           class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-100 focus:border-emerald-500 focus:bg-white rounded-xl outline-none transition-all duration-200 text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-600 mb-1.5 block">Пароль</label>
                                <div class="relative">
                                    <span class="material-icons-outlined absolute left-4 top-3.5 text-gray-400 text-xl">lock</span>
                                    <input type="password" name="password" placeholder="••••••••" required
                                           class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-100 focus:border-emerald-500 focus:bg-white rounded-xl outline-none transition-all duration-200 text-gray-700">
                                </div>
                            </div>
                            <button type="submit"
                                    class="w-full py-4 bg-gradient-to-r from-emerald-600 to-green-600 text-white font-bold rounded-xl hover:shadow-lg hover:shadow-emerald-200 transform hover:-translate-y-0.5 transition-all duration-200">
                                Войти в аккаунт
                            </button>
                        </div>
                    </form>
                    
                    <p class="text-center mt-6 text-gray-500">
                        Нет аккаунта? 
                        <a href="{{ url()->current() }}?register=1" class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">Зарегистрироваться</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
    @endguest

    {{-- Шапка (только для авторизованных) --}}
    @auth
    <header class="glass-card sticky top-0 z-50 border-b border-white/50">
        <div class="flex items-center justify-between px-8 py-3">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group cursor-pointer">
                    <div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200 group-hover:shadow-xl transition-all duration-200">
                        <span class="material-icons-outlined text-white text-2xl">mail</span>
                    </div>
                    <span class="text-2xl font-black tracking-tight">
                        <span class="text-gray-900">Mail</span><span class="text-emerald-600">Flow</span>
                    </span>
                </a>
            </div>
            
            {{-- Поиск (GET-форма) --}}
            <div class="flex-grow max-w-2xl mx-12">
                <form action="{{ route('emails.search') }}" method="GET" class="relative">
                    <span class="material-icons-outlined absolute left-4 top-3.5 text-gray-400 text-xl">search</span>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Поиск писем, контактов..." 
                           class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-200 focus:bg-white rounded-2xl pl-12 pr-4 py-3.5 outline-none transition-all duration-200 text-gray-700 placeholder-gray-400">
                </form>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-3 pl-3 pr-1 py-1.5 bg-gray-50 rounded-2xl">
                    <div class="text-right">
                        {{-- Теперь показываем только имя пользователя --}}
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-gray-500 hover:text-red-600 font-medium transition-colors">Выйти</button>
                        </form>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=059669&color=ffffff" 
                         class="w-10 h-10 rounded-xl shadow-md" alt="User">
                </div>
            </div>
        </div>
    </header>

    <div class="flex flex-grow overflow-hidden p-6 gap-6">
        {{-- Боковая панель --}}
        <aside class="w-72 flex flex-col space-y-4">
            <a href="#compose-modal" 
               class="group w-full bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-2xl p-4 shadow-lg shadow-emerald-200 hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 text-center block">
                <div class="flex items-center justify-center space-x-2">
                    <span class="material-icons-outlined">edit</span>
                    <span class="font-bold">Написать письмо</span>
                </div>
            </a>

            <nav class="space-y-2">
                <a href="{{ route('emails.inbox') }}" 
                   class="flex items-center justify-between px-5 py-3.5 bg-white shadow-sm hover:shadow-md rounded-2xl font-semibold text-gray-900 hover:text-emerald-600 transition-all duration-200 border border-transparent hover:border-emerald-100 {{ request()->routeIs('emails.inbox') ? 'bg-emerald-50 border-emerald-200' : '' }}">
                    <div class="flex items-center space-x-3">
                        <span class="material-icons-outlined {{ request()->routeIs('emails.inbox') ? 'text-emerald-600' : 'text-gray-400' }}">inbox</span>
                        <span>Входящие</span>
                    </div>
                    <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-bold">{{ \App\Models\Email::where('recipient_email', Auth::user()->email)->where('is_deleted', false)->count() }}</span>
                </a>
                
                <a href="{{ route('emails.sent') }}" 
                   class="flex items-center justify-between px-5 py-3.5 bg-white shadow-sm hover:shadow-md rounded-2xl font-semibold text-gray-900 hover:text-emerald-600 transition-all duration-200 border border-transparent hover:border-emerald-100 {{ request()->routeIs('emails.sent') ? 'bg-emerald-50 border-emerald-200' : '' }}">
                    <div class="flex items-center space-x-3">
                        <span class="material-icons-outlined {{ request()->routeIs('emails.sent') ? 'text-emerald-600' : 'text-gray-400' }}">send</span>
                        <span>Отправленные</span>
                    </div>
                    <span class="bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full text-xs font-bold">{{ \App\Models\Email::where('sender_id', Auth::id())->where('is_deleted', false)->count() }}</span>
                </a>
                
                <a href="{{ route('emails.starred') }}" 
   class="flex items-center justify-between px-5 py-3.5 bg-white shadow-sm hover:shadow-md rounded-2xl font-semibold text-gray-900 hover:text-emerald-600 transition-all duration-200 border border-transparent hover:border-emerald-100 {{ request()->routeIs('emails.starred') ? 'bg-emerald-50 border-emerald-200' : '' }}">
    <div class="flex items-center space-x-3">
        <span class="material-icons-outlined {{ request()->routeIs('emails.starred') ? 'text-emerald-600' : 'text-gray-400' }}">star</span>
        <span>Избранные</span>
    </div>
    <span class="bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full text-xs font-bold">
        {{ \App\Models\Email::where(function($q) { $q->where('recipient_email', Auth::user()->email)->orWhere('sender_id', Auth::id()); })->where('is_starred', true)->where('is_deleted', false)->count() }}
    </span>
</a>
                
                <a href="{{ route('emails.trash') }}" 
   class="flex items-center justify-between px-5 py-3.5 bg-white shadow-sm hover:shadow-md rounded-2xl font-semibold text-gray-900 hover:text-emerald-600 transition-all duration-200 border border-transparent hover:border-emerald-100 {{ request()->routeIs('emails.trash') ? 'bg-emerald-50 border-emerald-200' : '' }}">
    <div class="flex items-center space-x-3">
        <span class="material-icons-outlined {{ request()->routeIs('emails.trash') ? 'text-emerald-600' : 'text-gray-400' }}">delete</span>
        <span>Корзина</span>
    </div>
    <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-bold">
        {{ \App\Models\Email::where(function($q) { $q->where('recipient_email', Auth::user()->email)->orWhere('sender_id', Auth::id()); })->where('is_deleted', true)->count() }}
    </span>
</a>
            </nav>
        </aside>

        {{-- Основной контент --}}
        <main class="flex-grow flex flex-col glass-card rounded-3xl overflow-hidden">
            <div class="flex items-center justify-between px-6 py-3 border-b border-gray-100">
                <div class="flex items-center space-x-2">
                    <a href="{{ url()->current() }}" class="p-2 hover:bg-gray-50 rounded-xl transition-colors">
                        <span class="material-icons-outlined text-gray-400">refresh</span>
                    </a>
                </div>
                <div class="text-xs text-gray-400 font-medium">
                    Всего писем: {{ $emails->count() }}
                </div>
            </div>

            <div class="flex-grow overflow-y-auto p-3 space-y-1">
              @forelse($emails as $email)
    <a href="{{ route('emails.show', $email->id) }}" class="block email-item bg-white hover:bg-emerald-50/50 p-4 rounded-2xl cursor-pointer border border-transparent hover:border-emerald-100 transition-all duration-200">
        <div class="flex items-center space-x-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-100 to-green-100 flex items-center justify-center">
                <span class="font-bold text-emerald-700 text-sm">
                    {{ $email->sender ? mb_substr($email->sender->name, 0, 2) : substr($email->recipient_email, 0, 2) }}
                </span>
            </div>
            <div class="flex-grow min-w-0">
                <div class="flex items-center justify-between mb-1">
                    <h4 class="font-semibold text-gray-900 flex items-center gap-2">
                        {{-- Показываем только имя отправителя --}}
                        {{ $email->sender_id === Auth::id() ? 'Кому: '.$email->recipient_email : $email->sender->name }}
                        @if(!$email->is_read)
                            <span class="w-2 h-2 bg-emerald-500 rounded-full inline-block" title="Новое"></span>
                        @endif
                    </h4>
                    <span class="text-xs text-gray-400 font-medium">{{ $email->created_at->format('H:i') }}</span>
                </div>
                <p class="text-sm font-medium text-gray-800 truncate mb-0.5">{{ $email->subject }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Str::limit($email->body, 80) }}</p>
            </div>
            <div class="flex items-center space-x-2">
                {{-- Звезда и удаление работают через отдельные формы, они не должны срабатывать при клике на всю карточку, поэтому остановим всплытие --}}
                <form method="POST" action="{{ route('emails.toggleStar', $email->id) }}" class="inline" onclick="event.stopPropagation();">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="focus:outline-none">
                        <span class="material-icons-outlined {{ $email->is_starred ? 'text-yellow-500' : 'text-gray-300' }} hover:text-yellow-500 text-lg transition-colors">
                            {{ $email->is_starred ? 'star' : 'star_outline' }}
                        </span>
                    </button>
                </form>
                @if(request()->routeIs('emails.trash'))
<form method="POST" action="{{ route('emails.forceDestroy', $email->id) }}" class="inline" onclick="event.stopPropagation();">
    @csrf
    @method('DELETE')
    <button type="submit" class="hover:text-red-700 transition-all focus:outline-none" onclick="return confirm('Удалить навсегда? Это действие необратимо.')">
        <span class="material-icons-outlined text-red-400 text-lg">delete_forever</span>
    </button>
</form>
@endif
            </div>
        </div>
    </a>
@empty
    <div class="flex items-center justify-center h-full text-gray-400">
        <div class="text-center">
            <span class="material-icons-outlined text-6xl mb-4">inbox</span>
            <p class="text-lg font-medium">Писем нет</p>
        </div>
    </div>
@endforelse
            </div>
        </main>
    </div>

    {{-- Модальное окно создания письма --}}
    <div id="compose-modal">
        <div class="bg-gradient-to-r from-emerald-600 to-green-600 px-6 py-4 flex items-center justify-between">
            <span class="text-white font-semibold">Новое сообщение</span>
            <a href="#" class="text-white/80 hover:text-white transition-colors">
                <span class="material-icons-outlined text-xl">close</span>
            </a>
        </div>
        
        <form method="POST" action="{{ route('emails.send') }}">
            @csrf

            {{-- Блок ошибок валидации --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl m-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="p-6 space-y-4">
                <input type="email" name="recipient_email" placeholder="Кому (email)" required
                       class="w-full bg-transparent border-b-2 border-gray-100 py-3 outline-none text-gray-700 placeholder-gray-400 focus:border-emerald-500 transition-colors font-medium">
                <input type="text" name="subject" placeholder="Тема письма" required
                       class="w-full bg-transparent border-b-2 border-gray-100 py-3 outline-none text-gray-700 placeholder-gray-400 focus:border-emerald-500 transition-colors font-medium">
                <textarea name="body" placeholder="Напишите сообщение..." rows="8"
                          class="w-full bg-transparent outline-none text-gray-700 placeholder-gray-400 resize-none"></textarea>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                <button type="submit"
                        class="px-8 py-2.5 bg-gradient-to-r from-emerald-600 to-green-600 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-emerald-200 transform hover:-translate-y-0.5 transition-all duration-200">
                    Отправить
                </button>
            </div>
        </form>
    </div>
    <a href="#" class="modal-overlay"></a>
    @endauth

</body>
</html>