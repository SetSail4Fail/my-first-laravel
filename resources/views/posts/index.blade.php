@extends('layouts.app')

@section('content')
    <h1>Все посты</h1>
    
    @foreach($posts as $post)
        <div class="post">
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
            <small>Создан: {{ $post->created_at->format('d.m.Y H:i') }}</small>
        </div>
    @endforeach
@endsection