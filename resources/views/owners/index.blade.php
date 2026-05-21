<!doctype html>
<html>
<head>
    <title>Automobilių savininkai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Automobilių savininkai</h1>

    <a href="{{ route('owners.create') }}" class="btn btn-primary mb-3">Pridėti savininką</a>

    <table class="table table-bordered table-striped">
        <tr>
            <th>Vardas</th>
            <th>Pavardė</th>
            <th>Telefonas</th>
            <th>Email</th>
            <th>Adresas</th>
            <th>Veiksmai</th>
        </tr>

        @foreach($owners as $owner)
            <tr>
                <td>{{ $owner->name }}</td>
                <td>{{ $owner->surname }}</td>
                <td>{{ $owner->phone }}</td>
                <td>{{ $owner->email }}</td>
                <td>{{ $owner->address }}</td>
                <td>
                    <a href="{{ route('owners.edit', $owner->id) }}" class="btn btn-warning btn-sm">Redaguoti</a>

                    <form action="{{ route('owners.destroy', $owner->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Ar tikrai ištrinti?')">
                            Ištrinti
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
</body>
</html>
