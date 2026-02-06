@extends('layouts.main')

@section('header-title')
Создание поста
@endsection

@section('content')
<h1 class="contact_page_title">Создание поста</h1>
<form class="contact_form" action="{{ route('createPost') }}" method="POST">
    @csrf

    <label for="title">Название</label>
    <input type="text" placeholder="Введите название" name="title" id="title" value="{{ old('title') }}">

    <label for="anons">Анонс</label>
    <input type="text" placeholder="Введите текст анонса" name="anons" id="anons" value="{{ old('anons') }}">

    <label for="text">Сообщение</label>
    <textarea name="text" id="text">{{ old('text') }}</textarea>

    <button type="submit">Создать</button>
    @if ($errors->any())
    <div class="block-error">
        <ul>
            @foreach ($errors->all() as $err)
                <li class="li_error">{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</form>
@endsection
