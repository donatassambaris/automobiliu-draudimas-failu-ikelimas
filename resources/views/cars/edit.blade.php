<!doctype html>
<html>
<head>
    <title>{{ __('messages.edit_car') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1 class="mb-4">{{ __('messages.edit_car') }}</h1>

    <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label class="form-label">{{ __('messages.reg_number') }}</label>

        <input
            class="form-control mb-1 @error('reg_number') is-invalid @enderror"
            type="text"
            name="reg_number"
            value="{{ old('reg_number', $car->reg_number) }}"
        >

        @error('reg_number')
        <div class="text-danger mb-2">
            {{ $message }}
        </div>
        @enderror


        <label class="form-label">{{ __('messages.brand') }}</label>

        <input
            class="form-control mb-1 @error('brand') is-invalid @enderror"
            type="text"
            name="brand"
            value="{{ old('brand', $car->brand) }}"
        >

        @error('brand')
        <div class="text-danger mb-2">
            {{ $message }}
        </div>
        @enderror


        <label class="form-label">{{ __('messages.model') }}</label>

        <input
            class="form-control mb-1 @error('model') is-invalid @enderror"
            type="text"
            name="model"
            value="{{ old('model', $car->model) }}"
        >

        @error('model')
        <div class="text-danger mb-3">
            {{ $message }}
        </div>
        @enderror


        <label class="form-label">{{ __('messages.photos') }}</label>

        <p class="text-muted small">
            {{ __('messages.photo_hint') }}
        </p>

        <input
            type="file"
            name="photos[]"
            class="form-control mb-1 @error('photos.*') is-invalid @enderror"
            multiple
        >

        @error('photos.*')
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

    <hr>

    <h4>{{ __('messages.current_photos') }}</h4>

    @foreach($car->photos as $photo)

        <div class="mb-4">

            <img
                src="{{ asset('storage/' . $photo->photo) }}"
                width="250"
                class="img-thumbnail"
            >

            <form
                action="{{ route('car-photos.destroy', $photo->id) }}"
                method="POST"
                class="mt-2"
            >

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm">
                    {{ __('messages.delete_photo') }}
                </button>

            </form>

        </div>

    @endforeach

</div>

</body>
</html>
