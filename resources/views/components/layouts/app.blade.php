
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Lentrix</title>
</head>
<body>

    <!-- <h2>Lentrix</h2> -->

    <nav>
    <a href="{{ route('loans.index') }}">Loans</a> |
    <a href="{{ route('debtors.index') }}">Debtors</a> |
    <a href="{{ route('daily-collection.index') }}">Daily Collection</a>
    </nav>

    <hr>

    <main>
        {{ $slot }}
    </main>

</body>
</html>
