<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mailflow - Smart Mail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full flex flex-col overflow-hidden text-sm text-slate-700 bg-[#f0f9f4]">

    <!-- Auth Overlay -->
    <div id="auth-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md z-[200] flex items-center justify-center transition-opacity duration-500">
        <div class="bg-white w-full max-w-md p-8 rounded-[2.5rem] shadow-2xl border border-emerald-50 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
            
            <!-- Login Form -->
            <div id="login-form">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-icons-outlined text-emerald-600 text-3xl">lock</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-800">Вход в MailFlow</h2>
                    <p class="text-slate-400 mt-2">Добро пожаловать обратно!</p>
                </div>
                <div class="space-y-4">
                    <div class="relative">
                        <span class="material-icons-outlined absolute left-4 top-3.5 text-slate-400 text-lg">alternate_email</span>
                        <input type="email" id="login-email" placeholder="Email" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl outline-none transition-all">
                    </div>
                    <div class="relative">
                        <span class="material-icons-outlined absolute left-4 top-3.5 text-slate-400 text-lg">key</span>
                        <input type="password" id="login-pass" placeholder="Пароль" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl outline-none transition-all">
                    </div>
                    <button onclick="handleLogin()" class="w-full py-4 bg-black text-green-500 font-bold rounded-2xl hover:bg-emerald-700 hover:shadow-lg hover:shadow-emerald-200 transition-all">Войти</button>
                </div>
                <p class="text-center mt-6 text-slate-500">
                    Нет аккаунта? <button onclick="toggleAuth('register')" class="text-emerald-600 font-bold hover:underline">Создать</button>
                </p>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="hidden">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-icons-outlined text-emerald-600 text-3xl">person_add</span>
                    </div>
                    <h2 class="text-2xl font-black text-slate-800">Регистрация</h2>
                    <p class="text-slate-400 mt-2">Присоединяйтесь к нам сегодня</p>
                </div>
                <div class="space-y-4">
                    <div class="relative">
                        <span class="material-icons-outlined absolute left-4 top-3.5 text-slate-400 text-lg">person</span>
                        <input type="text" id="reg-name" placeholder="Ваше имя" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl outline-none transition-all">
                    </div>
                    <div class="relative">
                        <span class="material-icons-outlined absolute left-4 top-3.5 text-slate-400 text-lg">alternate_email</span>
                        <input type="email" id="reg-email" placeholder="Email" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl outline-none transition-all">
                    </div>
                    <div class="relative">
                        <span class="material-icons-outlined absolute left-4 top-3.5 text-slate-400 text-lg">key</span>
                        <input type="password" id="reg-pass" placeholder="Пароль" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-transparent focus:border-emerald-500 focus:bg-white rounded-2xl outline-none transition-all">
                    </div>
                    <button onclick="handleRegister()" class="w-full py-4 bg-black text-green-500 font-bold rounded-2xl hover:bg-emerald-700 hover:shadow-lg hover:shadow-emerald-200 transition-all">Зарегистрироваться</button>
                </div>
                <p class="text-center mt-6 text-slate-500">
                    Уже есть аккаунт? <button onclick="toggleAuth('login')" class="text-emerald-600 font-bold hover:underline">Войти</button>
                </p>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="flex items-center justify-between px-8 py-4 bg-[#f0f9f4] backdrop-blur-xl border-b border-white/20 sticky top-0 z-50">
        <div class="flex items-center space-x-8">
            <div class="flex items-center space-x-3 group cursor-pointer">
                <div class="relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-emerald-600 to-teal-600 rounded-xl blur opacity-25 group-hover:opacity-75 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative w-11 h-11 bg-white rounded-xl flex items-center justify-center shadow-sm">
                        <span class="material-icons-outlined text-transparent bg-clip-text bg-gradient-to-br from-emerald-600 to-teal-600">rocket_launch</span>
                    </div>
                </div>
                <span class="text-2xl font-black tracking-tight text-slate-800">Mail<span class="text-emerald-600">Flow</span></span>
            </div>
        </div>
        
        <div class="flex-grow max-w-2xl mx-12">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="material-icons-outlined text-slate-400 group-focus-within:text-emerald-500 transition-colors">search</span>
                </div>
                <input type="text" id="search-input" oninput="handleSearch()" placeholder="Найти что угодно..." class="w-full bg-white/60 border-2 border-transparent focus:border-emerald-100 focus:bg-white focus:shadow-2xl focus:shadow-emerald-100/50 transition-all duration-500 rounded-2xl pl-12 pr-4 py-3 outline-none text-slate-600 placeholder-slate-400">
            </div>
        </div>

        <div class="flex items-center space-x-5">
            <button class="relative p-2 text-slate-500 hover:text-emerald-600 transition-colors">
                <span class="material-icons-outlined">notifications</span>
                <span class="absolute top-2 right-2 w-2 h-2 bg-emerald-500 rounded-full border-2 border-white"></span>
            </button>
            <div class="flex items-center space-x-3 pl-2 border-3 bg-black border-black rounded-full">
                <div class="text-right hidden sm:block">
                    <p id="user-name-display" class="text-xs font-bold text-emerald-600">Гость</p>
                    <button onclick="logout()" class="text-[10px] text-red-500 font-medium hover:underline">Выйти</button>
                </div>
                <img id="user-avatar" src="https://ui-avatars.com/api/?name=Guest&background=ecfdf5&color=059669" class="w-10 h-10 rounded-xl shadow-inner border-3 border-white" alt="User">
            </div>
        </div>
    </header>

    <div class="flex flex-grow overflow-hidden p-4 gap-4">
        <!-- Sidebar -->
        <aside class="w-64 flex flex-col">
            <button onclick="document.getElementById('compose-modal').classList.remove('hidden')" class="relative group w-full mb-6">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl blur opacity-30 group-hover:opacity-60 transition duration-300"></div>
                <div class="relative flex items-center justify-center space-x-3 py-4 bg-black text-emerald-500 rounded-2xl transition-all">
                    <span class="material-icons-outlined text-sm">auto_fix_high</span>
                    <span class="font-bold tracking-wide">Создать</span>
                </div>
            </button>

            <nav class="space-y-1">
                <a href="#" class="flex items-center justify-between px-4 py-3 bg-white shadow-sm text-black rounded-2xl font-bold border border-emerald-50 hover:text-emerald-500 rounded-2xl transition-all group">
                    <div class="flex items-center space-x-3">
                        <span class="material-icons-outlined">inbox</span>
                        <span>Входящие</span>
                    </div>
                    <span id="inbox-count" class="bg-emerald-100 px-2 py-0.5 rounded-lg text-[10px]">0</span>
                </a>
                <a href="#" class="flex items-center justify-between px-4 py-3 bg-white shadow-sm text-black rounded-2xl font-bold border border-emerald-50 hover:text-emerald-500 rounded-2xl transition-all group">
                    <div class="flex items-center space-x-3">
                        <span class="material-icons-outlined group-hover:scale-110 transition-transform">send</span>
                    <span class="font-medium">Отправленные</span> 
                    </div>
                    <span id="inbox-count" class="bg-emerald-100 px-2 py-0.5 rounded-lg text-[10px]">0</span>
                </a>
            </nav>
            
        </aside>

        <!-- Main Content -->
        <main class="flex-grow flex flex-col bg-white/60 backdrop-blur-md rounded-[2rem] border border-white shadow-xl overflow-hidden">
            <div id="email-list" class="flex-grow overflow-y-auto p-4 space-y-3">
                @php
                    $senders = ['ВК', 'Green Peace', 'Nature Lab'];
                    $subjects = ['У вас новое сообщение', 'Новая инициатива', 'Ваш вклад оценен'];
                    $bodies = ['Мы внедрили новые стандарты...', 'Ваш проект получил отзыв...', 'Спасибо за участие...', 'Мы рады вам сообщить что у вас есть уникальная...', 'Вы сегодня молодцы...',];
                @endphp

                @foreach(range(1, 550) as $i)
                @php
                    $sender = $senders[array_rand($senders)];
                    $subject = $subjects[array_rand($subjects)];
                    $body = $bodies[array_rand($bodies)];
                    $time = rand(0, 23) . ':' . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT);
                @endphp
                <div class="email-item group relative bg-white/80 hover:bg-white p-4 rounded-2xl border border-transparent hover:border-emerald-100 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300 cursor-pointer">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mr-4 group-hover:bg-emerald-50 transition-colors">
                            <span class="material-icons-outlined text-slate-400 group-hover:text-emerald-500">person</span>
                        </div>
                        <div class="flex-grow min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-bold text-slate-800 truncate">{{ $sender }}</h4>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $time }}</span>
                            </div>
                            <p class="text-sm font-bold text-slate-700 truncate mb-0.5">{{ $subject }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $body }}</p>
                        </div>
                        <div class="ml-4 flex flex-col items-end space-y-2">
                            <div class="w-2 h-2 bg-emerald-500 rounded-full shadow-[0_0_8px_rgba(16,185,129,0.6)]"></div>
                            <button onclick="event.stopPropagation(); this.closest('.email-item').remove();" class="hidden group-hover:block text-red-700 transition-colors">
                                <span class="material-icons-outlined text-sm">delete</span>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </main>
    </div>

    <!-- Compose Modal -->
    <div id="compose-modal" class="hidden fixed bottom-0 right-8 w-[500px] bg-white border border-emerald-100 rounded-t-2xl shadow-2xl z-[100] overflow-hidden">
        <div class="bg-black px-4 py-3 flex items-center justify-between">
            <span class="text-green-500 font-bold">Новое сообщение</span>
            <button onclick="document.getElementById('compose-modal').classList.add('hidden')" class="text-green-500 hover:text-white"><span class="material-icons-outlined text-sm">close</span></button>
        </div>
        <div class="p-4 space-y-2">
            <input type="text" id="compose-to" placeholder="Получатели" class="w-full bg-transparent border-b border-black py-2 outline-none text-black placeholder-black focus:border-emerald-500 transition-colors">
            <input type="text" id="compose-subject" placeholder="Тема" class="w-full bg-transparent border-b border-black py-2 outline-none text-black placeholder-black focus:border-emerald-500 transition-colors">
            <textarea id="compose-body" placeholder="Введите текст сообщения..." class="w-full bg-transparent border-b border-black py-2 outline-none text-black placeholder-black focus:border-emerald-500 transition-colors"></textarea>
        </div>
        <div class="p-4 flex items-center justify-between bg-black">
            <button onclick="sendEmail()" class="px-8 py-2 bg-green-500 text-black font-bold rounded-lg hover:bg-emerald-700 transition-all">Отправить</button>
        </div>
    </div>

    <script>
        // Проверка сессии при загрузке
        window.onload = function() {
            if (localStorage.getItem('isLoggedIn') === 'true') {
                document.getElementById('auth-overlay').remove();
                updateUserInfo();
            }
            updateInboxCount();
        }

        function updateInboxCount() {
            const count = document.querySelectorAll('.email-item').length;
            const counter = document.getElementById('inbox-count');
            if (counter) counter.innerText = count;
        }

        function toggleAuth(type) {
            const login = document.getElementById('login-form');
            const register = document.getElementById('register-form');
            if (type === 'register') {
                login.classList.add('hidden');
                register.classList.remove('hidden');
            } else {
                register.classList.add('hidden');
                login.classList.remove('hidden');
            }
        }

        function handleRegister() {
            const name = document.getElementById('reg-name').value;
            const email = document.getElementById('reg-email').value;
            const pass = document.getElementById('reg-pass').value;

            if (!name || !email || !pass) {
                alert('Заполните все поля');
                return;
            }

            const users = JSON.parse(localStorage.getItem('users') || '[]');
            if (users.find(u => u.email === email)) {
                alert('Пользователь с таким email уже существует');
                return;
            }

            users.push({ name, email, pass });
            localStorage.setItem('users', JSON.stringify(users));
            alert('Регистрация успешна! Теперь войдите.');
            toggleAuth('login');
        }

        function handleLogin() {
            const email = document.getElementById('login-email').value;
            const pass = document.getElementById('login-pass').value;
            const users = JSON.parse(localStorage.getItem('users') || '[]');

            const user = users.find(u => u.email === email && u.pass === pass);

            if (user) {
                localStorage.setItem('isLoggedIn', 'true');
                localStorage.setItem('currentUser', JSON.stringify(user));
                
                const overlay = document.getElementById('auth-overlay');
                overlay.classList.add('opacity-0');
                setTimeout(() => {
                    overlay.remove();
                    updateUserInfo();
                }, 500);
            } else {
                alert('Неверный email или пароль');
            }
        }

        function updateUserInfo() {
            const user = JSON.parse(localStorage.getItem('currentUser'));
            if (user) {
                document.getElementById('user-name-display').innerText = user.name;
                document.getElementById('user-avatar').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=ecfdf5&color=059669`;
            }
        }

        function logout() {
            localStorage.removeItem('isLoggedIn');
            localStorage.removeItem('currentUser');
            location.reload();
        }

        function handleSearch() {
            const query = document.getElementById('search-input').value.toLowerCase();
            const emails = document.querySelectorAll('.email-item');
            
            emails.forEach(email => {
                const text = email.innerText.toLowerCase();
                if (text.includes(query)) {
                    email.style.display = 'flex';
                } else {
                    email.style.display = 'none';
                }
            });
        }

        function sendEmail() {
            const to = document.getElementById('compose-to').value;
            const subject = document.getElementById('compose-subject').value;
            const body = document.getElementById('compose-body').value;
            const list = document.getElementById('email-list');
            if (!to || !subject) { alert('Заполните поля'); return; }
            const now = new Date();
            const time = now.getHours() + ':' + String(now.getMinutes()).padStart(2, '0');
            const emailHtml = `
                <div class="email-item group relative bg-white/80 hover:bg-white p-4 rounded-2xl border border-transparent hover:border-emerald-100 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300 cursor-pointer animate-pulse">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mr-4 group-hover:bg-emerald-50 transition-colors">
                            <span class="material-icons-outlined text-slate-400 group-hover:text-emerald-500">person</span>
                        </div>
                        <div class="flex-grow min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-bold text-slate-800 truncate">${to}</h4>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">${time}</span>
                            </div>
                            <p class="text-sm font-bold text-slate-700 truncate mb-0.5">${subject}</p>
                            <p class="text-xs text-slate-500 truncate">${body}</p>
                        </div>
                        <div class="ml-4 flex flex-col items-end space-y-2">
                            <div class="w-2 h-2 bg-emerald-500 rounded-full shadow-[0_0_8px_rgba(16,185,129,0.6)]"></div>
                            <button onclick="event.stopPropagation(); this.closest('.email-item').remove();" class="hidden group-hover:block text-slate-300 hover:text-red-500 transition-colors">
                                <span class="material-icons-outlined text-sm">delete</span>
                            </button>
                        </div>
                    </div>
                </div>`;
            list.insertAdjacentHTML('afterbegin', emailHtml);
            document.getElementById('compose-modal').classList.add('hidden');
            updateInboxCount();
            setTimeout(() => list.firstElementChild.classList.remove('animate-pulse'), 2000);
        }

        function deleteEmail(btn) {
            btn.closest('.email-item').remove();
            updateInboxCount();
        }
    </script>
</body>
</html>