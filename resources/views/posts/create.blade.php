@extends('layouts.app')

@section('content')
    <h1>Создать новый пост</h1>
    
    <form method="POST" action="/posts">
        @csrf
        
        <div>
            <label>Заголовок:</label>
            <input type="text" name="title" required>
        </div>
        
        <div>
            <label>Текст:</label>
            <textarea name="content" required></textarea>
        </div>
        
        <button type="submit">Создать пост</button>
    </form>
@endsection