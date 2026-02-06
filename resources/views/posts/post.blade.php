@extends('layouts.main')

@section('header-title')
{{ $post->title }}
@endsection

@section('content')
<div class="post-detail-container">
    <main class="post-main-content">
        <article class="post-detail-card">
            <div class="post-header">
                <h1 class="post-title">{{ $post->title }}</h1>
            </div>

            <div class="post-body">
                <div class="post-anons">
                    <h2>Анонс</h2>
                    <p>{{ $post->anons }}</p>
                </div>
                
                <div class="post-fulltext">
                    <h2>Полный текст</h2>
                    <div class="post-content">
                        {!! nl2br(e($post->text)) !!}
                    </div>
                </div>
            </div>

            <div class="post-actions">
                <form action="{{ route('post.delete',['id'=>$post->id]) }}" method="POST" class="delete-form">
                    @csrf
                    <button type="submit" class="btn-delete" onclick="return confirmDelete()">
                        <svg class="delete-icon" viewBox="0 0 24 24">
                            <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                        </svg>
                        Удалить пост
                    </button>
                </form>
                
                <a href="{{ route('posts') }}" class="btn-back">
                    <svg class="back-icon" viewBox="0 0 24 24">
                        <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                    </svg>
                    Назад
                </a>
                <a href="{{ route('post.edit',$post->id) }}" class="btn-back">
                    Редактировать
                </a>
            </div>
        </article>
    </main>
    
    <aside class="post-sidebar">
        @include('includes.aside')
    </aside>
</div>

<script>
function confirmDelete() {
    return confirm('Вы уверены, что хотите удалить этот пост? Это действие необратимо.');
}
</script>
@endsection