@extends('layout')
@section('content')
<div class="container mt-4">
    <h2>Редактировать комментарий</h2>
    <form action="{{ route('comments.update', $comment) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="body">Текст комментария</label>
            <textarea name="body" id="body" class="form-control" rows="4" required>{{old('body', $comment->body)}}</textarea>
            @error('body')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary mt-2">Сохранить</button>
        <a href="{{ route('article.show', $comment->article_id) }}" class="btn btn-secondary mt-2">Отмена</a>
    </form>
</div>
@endsection