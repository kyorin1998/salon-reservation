<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>タスク一覧</title>
</head>
<body>
    <h1>タスク一覧</h1>
    <a href="{{ route('tasks.create') }}">新規追加</a>
    <ul>
        @forelse ($tasks as $task)
            <li>{{ $task->title }}</li>
        @empty
            <li>タスクはまだありません</li>
        @endforelse
    </ul>
</body>
</html>