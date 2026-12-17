<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業一覧</title>
</head>
<body>
    <h1>授業一覧</h1>

    <table border="1">
        <thead>
            <tr>
                <th>曜日</th>
                <th>時限</th>
                <th>授業名</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entries as $entry)
                <tr>
                    <td>{{ $entry->day_of_week }}</td>
                    <td>{{ $entry->period }}</td>
                    <td>{{ $entry->subject }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
