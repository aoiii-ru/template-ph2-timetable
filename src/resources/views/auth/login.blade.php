<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>ログイン</title>
</head>
<body class="bg-white">
    <h1 class="text-4xl font-bold text-stone-900 font-serif my-10 text-center">POSSE大学時間割</h1>

    <section class="max-w-xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-center text-stone-900 pb-6">ログイン</h2>
            <form method="POST" action="/login" class="flex flex-col gap-4" novalidate>
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold mb-2">メールアドレス</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="border rounded p-2 w-full">
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold mb-2">パスワード</label>
                    <input type="password" name="password" id="password" required
                        class="border rounded p-2 w-full">
                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="bg-blue-300 text-blue-800 hover:bg-blue-800 hover:text-white rounded px-4 py-2">
                    ログイン
                </button>
            </form>
            <p class="text-center mt-6">
                <a href="/register" class="text-blue-700 underline">ユーザー登録はこちら</a>
            </p>
        </div>
    </section>
</body>
</html>
