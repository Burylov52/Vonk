<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $email->subject }} – MailFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #f0fdfa 100%); }
    </style>
</head>
<body class="h-full flex flex-col p-6">
    <div class="max-w-3xl mx-auto w-full bg-white rounded-3xl shadow-xl shadow-emerald-100/50 p-8">
        <a href="{{ url()->previous() }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-800 mb-6">
            <span class="material-icons-outlined mr-2">arrow_back</span>
            Назад
        </a>
        <h1 class="text-2xl font-black text-gray-900 mb-4">{{ $email->subject }}</h1>
        <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center text-white font-bold">
                    {{ $email->sender ? mb_substr($email->sender->name, 0, 2) : substr($email->recipient_email, 0, 2) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">
                        {{ $email->sender_id === Auth::id() ? 'Вы' : ($email->sender->company ?? $email->sender->name) }}
                    </p>
                    <p class="text-sm text-gray-500">
                        {{ $email->sender_id === Auth::id() ? 'Кому: '.$email->recipient_email : ($email->sender->company ?? $email->sender->email) }}
                    </p>
                </div>
            </div>
            <div class="text-right text-sm text-gray-400">
                {{ $email->created_at->translatedFormat('d M Y, H:i') }}
            </div>
        </div>
        <div class="prose max-w-none text-gray-700 whitespace-pre-wrap">
            {{ $email->body ?: 'Без содержимого' }}
        </div>
        <div class="mt-8 flex items-center justify-end space-x-4 border-t border-gray-100 pt-6">
            <form method="POST" action="{{ route('emails.toggleStar', $email->id) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="flex items-center px-4 py-2 text-sm font-medium text-gray-600 hover:text-yellow-600 bg-gray-50 hover:bg-yellow-50 rounded-xl transition">
                    <span class="material-icons-outlined mr-2 {{ $email->is_starred ? 'text-yellow-500' : '' }}">
                        {{ $email->is_starred ? 'star' : 'star_outline' }}
                    </span>
                    {{ $email->is_starred ? 'Убрать из избранного' : 'В избранное' }}
                </button>
            </form>
            <form method="POST" action="{{ route('emails.destroy', $email->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Удалить письмо?')" class="flex items-center px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-xl transition">
                    <span class="material-icons-outlined mr-2">delete</span>
                    Удалить
                </button>
            </form>
        </div>
    </div>
</body>
</html>