@extends('layouts.app')

@section('title', 'Patients')

@section('content')
<form method="GET" action="{{ route('patients.index') }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or phone">
    <button type="submit">Search</button>
</form>
<h2>Patient List</h2><p>Total Patients: {{ $patients->total() }}</p>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Age</th>
        <th>Photo</th>
    </tr>

    @foreach($patients as $patient)
    <tr>
        <td>{{ $patient->id }}</td>
        <td>{{ $patient->name }}</td>
        <td>{{ $patient->phone }}</td>
        <td>{{ $patient->age }}</td>
        <td>
            @if($patient->photo)
                <img src="{{ asset('storage/'.$patient->photo) }}" width="80">
            @else
                No Image
            @endif
        </td>
    </tr>
    @endforeach

</table>

<div style="margin-top: 20px;">
    {{ $patients->links() }}
</div>

@endsection
