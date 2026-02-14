@extends('layouts.app')


@section('title', 'Home Page')


@section('content')
    <h1>Welcome {{ $name }}</h1>
    <ul>
        @foreach($skills as $skill)
        <li>{{$skill}}</li>
        @endforeach
    </ul>


    @if($name)
    <p>Name exists</p>
    @else
        <p>No name</p>
    @endif



    @foreach($skills as $skill)
    <p>{{ $loop->iteration }}. {{ $skill }}</p>
    @endforeach


    @isset($name)
    <p>Name is set</p>
    @endisset


@endsection


