@extends('layouts.main')

@section('header-title')
Посты
@endsection

@section('content')
@foreach ($posts as $post)
    <ul>
        <li>{{ $post->title }}</li>
        <li>{{ $post->anons }}</li>
        <li>{{ $post->text }}</li>
    </ul>
@endforeach
@include('includes.aside')
@endsection
