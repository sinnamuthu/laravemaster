@extends('layouts.app')

@section('title', 'Add Patient')

@section('content')
<h2>Add Patient</h2>
@if ($errors->any())
    <ul style="color:red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('patients.store') }}" enctype="multipart/form-data">
    @csrf

    <label>Name</label><br>
    <input type="text" name="name"><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone"><br><br>

    <label>Age</label><br>
    <input type="number" name="age"><br><br>

    <label>Photo</label><br>
    <input type="file" name="photo"><br><br>

    <button type="submit">Save</button>
</form>
@endsection
