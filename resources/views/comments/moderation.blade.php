@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Модерация комментариев</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($comments as $comment)
        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Статья:</strong> {{ $comment->article->title ?? 'Удалена' }}</p>
                <p><strong>Автор:</strong> {{ $comment->user->name ?? 'Аноним' }}</p>
                <p><strong>Текст:</strong> {{ $comment->body }}</p>
                
                <div class="d-flex gap-2">
                    <form action="{{ route('comments.approve', $comment) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Принять</button>
                    </form>

                    <form action="{{ route('comments.reject', $comment) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Отклонить</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p>Нет комментариев, ожидающих модерации.</p>
    @endforelse
</div>
@endsection