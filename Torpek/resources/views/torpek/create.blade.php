<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Torpe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Create Torpe</h1>
        <a href="{{ route('torpek.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('torpek.store') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="clan" class="form-label">Clan</label>
            <input type="text" class="form-control" id="clan" name="clan" value="{{ old('clan') }}">
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <select id="gender" name="gender" class="form-select">
                <option value="">Choose...</option>
                <option value="F" {{ old('gender') === 'F' ? 'selected' : '' }}>F</option>
                <option value="N" {{ old('gender') === 'N' ? 'selected' : '' }}>N</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="weight" class="form-label">Weight</label>
                <input type="number" min="0" class="form-control" id="weight" name="weight" value="{{ old('weight') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="height" class="form-label">Height</label>
                <input type="number" min="0" class="form-control" id="height" name="height" value="{{ old('height') }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary" href="{{ route('torpek.store') }}">Create</button>
    </form>
</div>
</body>
</html>
