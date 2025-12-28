@extends('layout.admin-master')

@section('content')
<div class="container p-3">
    <h2 class="mb-4">E’lonni tahrirlash</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">

            <!-- Title -->
            <div class="col-md-6">
                <label class="form-label">Sarlavha</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $property->title) }}" required>
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

          <div class="col-6 mb-3">
    <label for="district_id" class="form-label">Rayon tanlang</label>
    <select name="district_id" id="district_id" class="form-control @error('district_id') is-invalid @enderror" required>
        <option value="">-- Rayoni tanlang --</option>
        @foreach($districts as $district)
            <option value="{{ $district->id }}" {{ old('district_id', $property->district_id ?? '') == $district->id ? 'selected' : '' }}>
                {{ $district->name }}
            </option>
        @endforeach
    </select>
    @error('district_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


            <!-- Price -->
            <div class="col-md-6">
                <label class="form-label">Narx</label>
                <input type="number" name="price" class="form-control"
                       value="{{ old('price', $property->price) }}" required>
                       @error('price')
    <small class="text-danger">{{ $message }}</small>
@enderror

            </div>

            <!-- Phone -->
            <div class="col-md-6">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone', $property->phone) }}" required>
                       @error('phone')
    <small class="text-danger">{{ $message }}</small>
@enderror

            </div>

               <div class="col-md-6">
                <label class="form-label">Joylashuv</label>
                <input type="text" name="address" class="form-control"
                       value="{{ old('address', $property->address) }}" required>
                @error('address')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <!-- Description -->
            <div class="col-12">
                <label class="form-label">Tavsif</label>
                <textarea name="description" rows="5" class="form-control">
                    {{ old('description', $property->description) }}
                </textarea>
                @error('description')
    <small class="text-danger">{{ $message }}</small>
@enderror

            </div>

<div class="mb-3">
    <label class="form-label">Agent</label>
    <select name="agent_id" class="form-control">
        <option value="">-- Agent tanlang --</option>

        @foreach($agents as $agent)
            <option value="{{ $agent->id }}"
                {{ $property->agent_id == $agent->id ? 'selected' : '' }}>
                {{ $agent->name }} ({{ $agent->email }})
            </option>
        @endforeach
    </select>
</div>



        <!-- Status -->
       @php
    $statuses = [
        'pending' => 'Kutilmoqda',
        'approved' => 'Tasdiqlangan',
        'assigned' => 'Biriktirilgan',
        'sold' => 'Sotilgan',
    ];
@endphp

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        @foreach($statuses as $key => $label)
            <option value="{{ $key }}" {{ $property->status == $key ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>


            <!-- Mavjud rasmlar -->
            <div class="col-12">
                <label class="form-label">Mavjud rasmlar</label>
                <div id="existing-images" class="d-flex flex-wrap mb-2">

                    @foreach($property->images as $img)
                        <div class="position-relative me-2 mb-2 existing-image" data-id="{{ $img->id }}">
                            <img src="{{ asset('storage/'.$img->image) }}" alt="rasm" width="80" style="border-radius:4px;">
                            <button type="button"
                                    class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-existing-image"
                                    data-id="{{ $img->id }}">×</button>
                        </div>
                        @error('images')
    <small class="text-danger">{{ $message }}</small>
@enderror

@error('images.*')
    <small class="text-danger">{{ $message }}</small>
@enderror

                    @endforeach

                </div>
            </div>

            <!-- Yangi rasm qo‘shish -->
            <div class="col-12 mb-3">
                <label>Yangi rasm qo‘shish</label>
                <div id="images-container"></div>

                <button type="button" id="add-image-btn" class="btn btn-secondary btn-sm mt-2">
                    + Rasm qo‘shish
                </button>
            </div>

            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-success">Saqlash</button>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Yangi input qo‘shish
    document.getElementById('add-image-btn').addEventListener('click', function() {
        const container = document.getElementById('images-container');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'images[]';
        input.accept = 'image/*';
        input.className = 'form-control mb-2';
        container.appendChild(input);
    });

    // Mavjud rasmni o‘chirish (event delegation)
    document.getElementById('existing-images').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-existing-image')) {

            const imageId = e.target.getAttribute('data-id');
            const imageDiv = e.target.closest('.existing-image');

            fetch("{{ route('property.image.delete', '') }}/" + imageId, {
                method: 'DELETE',
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "Accept": "application/json"
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    imageDiv.remove();
                }
            });
        }
    });

});
</script>

@endsection
