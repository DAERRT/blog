@extends('layouts.main')

@section('header-title')
Страница контактов
@endsection

@section('content')
<h1 class="contact_page_title">Contact page</h1>
<form class="contact_form" action="{{ route('contact.post') }}" method="POST">
    @csrf

    <label for="name">Имя</label>
    <input type="text" placeholder="Введите имя" name="name" id="name" value="{{ old('name') }}">

    <label for="email">Email</label>
    <input type="text" placeholder="Введите email" name="email" id="email" value="{{ old('email') }}">

    <label for="subject">Тема</label>
    <input type="text" placeholder="Введите тему" name="subject" id="subject" value="{{ old('subject') }}">
    
    <label for="meassage">Сообщение</label>
    <textarea placeholder="Введите сообщение" name="message" id="message">{{ old('message') }}</textarea>

    <button type="submit">Отправить</button>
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
