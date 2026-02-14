@extends('layouts.app')

@section('title', 'Appointments')

@section('content')

<table border="1">
    <tr>
        <th>Patient Name</th>
        <th>Doctor Name</th>
        <th>Date</th>

    </tr>

    @foreach($appointments as $appointment)
    <tr>
        <td>{{ $appointment->patient->name }}</td>
        <td>{{ $appointment->doctor->name }}</td>
        <td>{{ $appointment->appointment_date }}</td>

    </tr>
    @endforeach

</table>

@endsection
