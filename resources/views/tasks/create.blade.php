<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>タスク追加</title>
</head>
<body>
    <h1>タスク追加</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <button type="submit">追加</button>
    </form>

    <p><a href="{{ route('tasks.index') }}">一覧へ戻る</a></p>
</body>
</html>