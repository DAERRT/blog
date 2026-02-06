@extends('layouts.main')

@section('header-title')
Посты
@endsection

@section('content')
@if($posts->count() > 0)
    @foreach ($posts as $post)
    <div class="posts">
        <ul>
            <li><a href="{{ route('post',['id'=>$post->id]) }}">{{ $post->title }}</a></li>
            <li>{{ $post->anons }}</li>
        </ul>
    </div>
    @endforeach
@else
    <div class="no-posts">
        Пока нет ни одного поста. Будьте первым!
    </div>
@endif

<form action="{{ route('create') }}" method="GET">
    <button class="create-post" type="submit">Создать пост</button>
</form>
@endsection
