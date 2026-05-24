<!doctype html>
<html>
<head>
    <title>{{ __('messages.edit_owner') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1 class="mb-4">{{ __('messages.edit_owner') }}</h1>

    <form action="{{ route('owners.update', $owner->id) }}" method="POST">

        @csrf
        @method('PUT')

        <input
            class="form-control mb-1 @error('name') is-invalid @enderror"
            type="text"
            name="name"
            value="{{ old('name', $owner->name) }}"
            placeholder="{{ __('messages.name') }}"
        >

        @error('name')
        <div class="text-danger mb-2">
            {{ $message }}
        </div>
        @enderror


        <input
            class="form-control mb-1 @error('surname') is-invalid @enderror"
            type="text"
            name="surname"
            value="{{ old('surname', $owner->surname) }}"
            placeholder="{{ __('messages.surname') }}"
        >

        @error('surname')
        <div class="text-danger mb-2">
            {{ $message }}
        </div>
        @enderror


        <input
            class="form-control mb-1 @error('phone') is-invalid @enderror"
            type="text"
            name="phone"
            value="{{ old('phone', $owner->phone) }}"
            placeholder="{{ __('messages.phone') }}"
        >

        @error('phone')
        <div class="text-danger mb-2">
            {{ $message }}
        </div>
        @enderror


        <input
            class="form-control mb-1 @error('email') is-invalid @enderror"
            type="email"
            name="email"
            value="{{ old('email', $owner->email) }}"
            placeholder="{{ __('messages.email') }}"
        >

        @error('email')
        <div class="text-danger mb-2">
            {{ $message }}
        </div>
        @enderror


        <input
            class="form-control mb-1 @error('address') is-invalid @enderror"
            type="text"
            name="address"
            value="{{ old('address', $owner->address) }}"
            placeholder="{{ __('messages.address') }}"
        >

        @error('address')
        <div class="text-danger mb-3">
            {{ $message }}
        </div>
        @enderror


        <button class="btn btn-success">
            {{ __('messages.update') }}
        </button>

        <a href="{{ route('owners.index') }}" class="btn btn-secondary">
            {{ __('messages.back') }}
        </a>

    </form>

</div>

</body>
</html>
