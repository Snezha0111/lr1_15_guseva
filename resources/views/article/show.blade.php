@extends('layout')
@section('content')
<div class="card" style="width: 30rem;">
  <div class="card-body">
    <h5 class="card-title">{{$article->title}}</h5>
    <h6 class="card-subtitle mb-2 text-muted">{{$article->shortDesc}}</h6>
    <p class="card-text">{{$article->desc}}</p>
    <a href="/article/{{$article->id}}/edit" class="btn btn-link">Редактировать</a>
    <form action="/article/{{$article->id}}" method="post">
        @method('DELETE')
        @csrf
        <button type="submit" class="btn btn-link">Удалить</button>
    </form>
  </div>
</div>
<hr>
    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif
<h3>Комментарии</h3>
@forelse($article->comments()->where('is_approved', true)->get() as $comment)
    <div class="card mb-2">
        <div class="card-body">
            <p class="mb-1">{{ $comment->body }}</p>
            <small class="text-muted">
                Автор: {{ $comment->user->name ?? 'Аноним' }}
            </small>

            @can('manage-comment', $comment)
                <div class="mt-2">
                    <a href="{{ route('comments.edit', $comment) }}" class="btn btn-sm btn-warning">Редактировать</a>

                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить комментарий?')">Удалить</button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
@empty
    <p>Пока нет одобренных комментариев. Будьте первым оставивишим его!</p>
@endforelse

@auth
    <form action="{{ route('comments.store', $article) }}" method="POST" class="mt-3">
        @csrf
        <div class="form-group">
            <textarea name="body" class="form-control" rows="3" placeholder="Напишите комментарий..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Отправить</button>
    </form>
@else
    <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
@endauth

@endsection