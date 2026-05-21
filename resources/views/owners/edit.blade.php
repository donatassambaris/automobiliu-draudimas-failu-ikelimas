<!doctype html>
<html>
<head>
    <title>Redaguoti savininką</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Redaguoti savininką</h1>

    <form action="{{ route('owners.update', $owner->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input class="form-control mb-2" type="text" name="name" value="{{ $owner->name }}">
        <input class="form-control mb-2" type="text" name="surname" value="{{ $owner->surname }}">
        <input class="form-control mb-2" type="text" name="phone" value="{{ $owner->phone }}">
        <input class="form-control mb-2" type="email" name="email" value="{{ $owner->email }}">
        <input class="form-control mb-2" type="text" name="address" value="{{ $owner->address }}">

        <button class="btn btn-success">Atnaujinti</button>
        <a href="{{ route('owners.index') }}" class="btn btn-secondary">Atgal</a>
    </form>
</div>
</body>
</html>
