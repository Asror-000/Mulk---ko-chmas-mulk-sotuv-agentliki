@extends('layout.admin-master')

@section('content')
<div class="container">

    <h2>Pending Propertylar</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomi</th>
                <th>Manzil</th>
                <th>Rayon</th>
                <th>Agent tayinlash</th>
            </tr>
        </thead>

        <tbody>
            @foreach($properties as $property)
                <tr>
                    <td>{{ $property->id }}</td>
                    <td>{{ $property->title }}</td>
                    <td>{{ $property->address }}</td>
                    <td>{{ $property->district->name }}</td>

                    <td>
                        <!-- Button to open modal -->
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal{{ $property->id }}">
                            Agent tayinlash
                        </button>

                        <!-- Modal -->
<div class="modal fade" id="assignModal{{ $property->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.properties.assign', $property->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agent tanlang</h5>
                </div>

                <div class="modal-body">
                    <select name="agent_id" class="form-control" required>
                        @foreach (\App\Models\User::where('role', 'agent')->get() as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }} - {{ $agent->email }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Saqlash</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Yopish</button>
                </div>
            </div>
        </form>
    </div>
</div>


                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection
