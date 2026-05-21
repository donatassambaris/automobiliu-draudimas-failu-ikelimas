<!doctype html>
<html>
<head>
    <title>Pridėti savininką</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Pridėti savininką</h1>

    <form action="{{ route('owners.store') }}" method="POST">
        @csrf

        <input class="form-control mb-2" type="text" name="name" placeholder="Vardas">
        <input class="form-control mb-2" type="text" name="surname" placeholder="Pavardė">
        <input class="form-control mb-2" type="text" name="phone" placeholder="Telefonas">
        <input class="form-control mb-2" type="email" name="email" placeholder="Email">
        <input class="form-control mb-2" type="text" name="address" placeholder="Adresas">

        <button class="btn btn-success">Išsaugoti</button>
        <a href="{{ route('owners.index') }}" class="btn btn-secondary">Atgal</a>
    </form>
</div>
</body>
</html>
