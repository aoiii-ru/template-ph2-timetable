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
                <h3 class="text-lg font-bold text-center text-stone-900 pb-4">授業登録</h3>
                <a href="/entries" class="absolute right-0 text-blue-700 underline">自分の時間割に戻る</a>
            </div>
            <div class="flex flex-col items-center gap-3">
                <form method="POST" action="/entries" class="flex items-end gap-4">
                    @csrf
                    <div>
                        <label for="course_id" class="block text-sm text-center font-semibold mb-2">登録する授業を選択</label>
                        <select name="course_id" id="course_id" class="border rounded p-2">
                            <option value="">授業を選択してください</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                    {{ ['月', '火', '水', '木', '金'][$course->day - 1] }}
                                    {{ $course->period }}限：{{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-300 text-blue-800 hover:bg-blue-800 hover:text-white rounded px-4 py-2">登録</button>
                </form>
                @error('course_id')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>
</body>
</html>