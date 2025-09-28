@extends('layouts.app')

@section('content')
    <h1>Hello, {{ $user->name }}</h1>
    
    @foreach($user->posts as $post)
        <div class="post">
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
        </div>
    @endforeach
@endsection