<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Torpek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Torpek</h1>
        <a href="{{ route('torpek.create') }}" class="btn btn-primary">Új Törpe</a>
        <a href="{{ route('tarnak.index') }}" class="btn btn-primary">Tarnák</a>
    </div>

    @if(isset($torpek) && $torpek->isEmpty())
        <div class="alert alert-info">No items found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Clan</th>
                    <th>Gender</th>
                </tr>
                </thead>
                <tbody>
                @foreach($torpek as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name ?? '—' }}</td>
                        <td>{{ $item->clan ?? '—' }}</td>
                        <td>{{ $item->gender ?? '—' }}</td>
                        <td class="text-end">
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
</body>
</html>