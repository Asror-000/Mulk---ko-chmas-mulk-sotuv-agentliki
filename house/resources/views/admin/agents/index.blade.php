@extends('layout.admin-master')

@section('content')
<div class="container p-3">
    <h2 class="mb-4">Agentlar ro'yxati</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ism</th>
                <th>Email</th>
                <th>Telefon</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agents as $agent)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $agent->name }}</td>
                    <td>{{ $agent->email }}</td>
                    <td>{{ $agent->phone ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Agentlar yo‘q</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
