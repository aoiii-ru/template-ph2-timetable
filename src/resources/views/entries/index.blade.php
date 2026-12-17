<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>時間割登録</title>
</head>
<body class="bg-white">
    <h1 class="text-4xl font-bold text-stone-900 font-serif my-10 text-center">POSSE大学時間割</h1>

    <div class="max-w-3xl mx-auto px-4 mb-6 flex items-center justify-between">
        <h2 class="text-lg font-bold text-stone-900">{{ auth()->user()->name }}さんの時間割</h2>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="bg-slate-200 hover:bg-slate-300 rounded px-4 py-2">ログアウト</button>
        </form>
    </div>

    <section class="flex justify-center items-stretch mx-20">
        <div class="bg-white shadow rounded-lg p-6 flex-1">
            <div class="relative flex justify-center pb-4">
                <h3 class="text-lg font-bold text-center text-stone-900 pb-4">時間割</h3>
                <p class="absolute right-0 flex flex-col gap-2 justify-center items-center lg:flex-row">
                    <a href="/entries/create" class="text-blue-700 underline">授業を選んで登録する</a>
                    <a href="/courses" class="text-blue-700 underline">授業一覧から登録する</a>
                </p>
            </div>
            <table class="text-sm mx-auto w-full">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">曜日</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">時限</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">授業名</th>
                        <th class="px-4 py-2 font-semibold whitespace-nowrap">教室</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 text-center">
                    @forelse ($entries as $course)
                            <tr>
                            <td class="px-4 py-4 font-medium whitespace-nowrap">{{ ['月', '火', '水', '木', '金'][$course->course->day - 1] }}曜日</td>
                            <td class="px-4 py-4 font-medium whitespace-nowrap">{{ $course->course->period }}</td>
                            <td class="px-4 py-4 font-medium whitespace-nowrap">{{ $course->course->name }}</td>
                            <td class="px-4 py-4 font-medium whitespace-nowrap">{{ $course->course->room }}</td>
                            <td class="px-4 py-4">
                                <form action="/entries/{{ $course->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 bg-red-300 rounded-lg hover:bg-red-600 hover:text-white">削除</button>
                                </form>
                            </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-400">まだ授業が登録されていません</td>
                            </tr>
                            @endforelse
                </tbody>
            </table>
        </div>
    </section>
</body>
</html>