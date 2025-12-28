@extends('layouts.app')

@section('content')
<div class="container">
<form method="POST" action="{{ route('articles.update', $article) }}">
@csrf
@method('PUT')

<input name="title" value="{{ $article->title }}" class="form-control mb-2">
<textarea name="content" class="form-control mb-2">{{ $article->content }}</textarea>

<button class="btn btn-warning">Modifier</button>
</form>
</div>
@endsection
