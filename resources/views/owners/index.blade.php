<!doctype html>
<html>
<head>
    <title>{{ __('messages.owners') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="mb-0">{{ __('messages.owners') }}</h1>

        <div class="d-flex gap-2 align-items-center">

            <a href="/lang/lt" class="btn btn-outline-primary btn-sm">
                LT
            </a>

            <a href="/lang/en" class="btn btn-outline-dark btn-sm">
                EN
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                @csrf

                <button class="btn btn-secondary btn-sm">
                    {{ __('messages.logout') }}
                </button>
            </form>

        </div>

    </div>

    <a href="{{ route('owners.create') }}" class="btn btn-primary mb-3">
        {{ __('messages.add_owner') }}
    </a>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
        <tr>
            <th>{{ __('messages.name') }}</th>
            <th>{{ __('messages.surname') }}</th>
            <th>{{ __('messages.phone') }}</th>
            <th>{{ __('messages.email') }}</th>
            <th>{{ __('messages.address') }}</th>
            <th>{{ __('messages.cars') }}</th>
            <th>{{ __('messages.actions') }}</th>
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
                        <div class="mb-3">
                            <strong>{{ $car->brand }}</strong>
                            {{ $car->model }}
                            <span class="badge bg-secondary">
                                {{ $car->reg_number }}
                            </span>
                            <br>
                            <a href="{{ route('cars.edit', $car->id) }}"
                               class="btn btn-sm btn-outline-warning mt-2">
                                Redaguoti automobilį
                            </a>
                        </div>
                    @endforeach
                </td>

                <td>
                    <a href="{{ route('owners.edit', $owner->id) }}"
                       class="btn btn-warning btn-sm">
                        {{ __('messages.edit') }}
                    </a>

                    <form action="{{ route('owners.destroy', $owner->id) }}"
                          method="POST"
                          style="display:inline-block;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            {{ __('messages.delete') }}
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
