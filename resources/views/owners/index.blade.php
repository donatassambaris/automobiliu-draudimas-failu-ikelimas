<!doctype html>
<html>
<head>
    <title>Automobilių savininkai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1 class="mb-4">Automobilių savininkai</h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button class="btn btn-secondary mb-3">
            Logout
        </button>
    </form>

    <a href="{{ route('owners.create') }}" class="btn btn-primary mb-3">
        Pridėti savininką
    </a>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
        <tr>
            <th>Vardas</th>
            <th>Pavardė</th>
            <th>Telefonas</th>
            <th>Email</th>
            <th>Adresas</th>
            <th>Automobiliai</th>
            <th>Veiksmai</th>
        </tr>
        </thead>

        <tbody>

        @foreach($owners as $owner)

            <tr>

                <td>{{ $owner->name }}</td>
                <td>{{ $owner->surname }}</td>
                <td>{{ $owner->phone }}</td>
                <td>{{ $owner->email }}</td>
                <td>{{ $owner->address }}</td>

                <td>

                    @foreach($owner->cars as $car)

                        <div class="mb-2">

                            <strong>{{ $car->brand }}</strong>
                            {{ $car->model }}

                            <span class="badge bg-secondary">
                                {{ $car->reg_number }}
                            </span>

                        </div>

                    @endforeach

                </td>

                <td>

                    <a href="{{ route('owners.edit', $owner->id) }}"
                       class="btn btn-warning btn-sm">
                        Redaguoti
                    </a>

                    <form action="{{ route('owners.destroy', $owner->id) }}"
                          method="POST"
                          style="display:inline-block;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Ištrinti
                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

</body>
</html>
