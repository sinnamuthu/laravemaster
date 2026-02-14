@extends('layouts.app')

@section('title', 'service')

@section('content')

@php
    $hour = now()->format('H');
@endphp

@if ($hour < 12)
    🌅 Good Morning
@elseif ($hour < 17)
    ☀️ Good Afternoon
@elseif ($hour < 21)
    🌇 Good Evening
@else
    🌙 Good Night
@endif
    @foreach($loa as $la)
    <p>{{$la}}</p>
    @endforeach

    <p>Date: {{$currentDate}}</p>
    <p>Time: {{$currentTime}}</p>

    
@endsection