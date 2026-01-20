<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tarnak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Tarnak</h1>
        <a href="{{ route('tarnak.create') }}" class="btn btn-primary">Új Tarna</a>
        <a href="{{ route('torpek.index') }}" class="btn btn-primary">Törpék</a>
    </div>

    @if(isset($tarnak) && $tarnak->isEmpty())
        <div class="alert alert-info">No items found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Stone type</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tarnak as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name ?? '—' }}</td>
                        <td>{{ $item->kozet_id ?? '—' }}</td>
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
