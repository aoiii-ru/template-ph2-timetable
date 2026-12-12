<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>授業登録</title>
</head>
<body class="bg-white">
    <h1 class="text-4xl font-bold text-stone-900 font-serif my-10 text-center">POSSE大学時間割</h1>

    <section class="max-w-3xl mx-auto">
        <div class="bg-white shadow rounded-lg p-6 flex-1">
            <div class="relative flex items-center justify-center pb-4">
                @error('course_id')
                <p class="absolute left-0 text-red-600 pt-2">{{ $message }}</p>
                @enderror
                <h3 class="text-lg font-bold text-center text-stone-900 pb-4">授業一覧</h3>
                <a href="/entries" class="absolute right-0 text-blue-700 underline">自分の時間割に戻る</a>
            </div>
                <table class="text-sm mx-auto w-full">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="px-4 py-2 font-semibold text-left">曜日・時限</th>
                            <th class="px-4 py-2 font-semibold text-left">授業名</th>
                            <th class="px-4 py-2 font-semibold text-left">教員</th>
                            <th class="px-4 py-2 font-semibold text-left">教室</th>
                            <th class="px-4 py-2 font-semibold text-center">登録</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600">
                        @foreach ($courses as $course)
                            <tr>
                                <td class="px-4 py-3">
                                    {{ ['月', '火', '水', '木', '金'][$course->day - 1] }}
                                    {{ $course->period }}限
                                </td>
                                <td class="px-4 py-3">{{ $course->name }}</td>
                                <td class="px-4 py-3">{{ $course->teacher }}</td>
                                <td class="px-4 py-3">{{ $course->room }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if ($course->timetableEntries->isNotEmpty())
                                        <button disabled class="bg-gray-300 text-gray-600 rounded px-4 py-2">登録済み</button>
                                    @else
                                        <form method="POST" action="/entries">
                                            @csrf
                                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                                            <button type="submit" class="bg-blue-300 text-blue-800 hover:bg-blue-800 hover:text-white rounded px-4 py-2">登録</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
        </div>
    </section>
</body>
</html>