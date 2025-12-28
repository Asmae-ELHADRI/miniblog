

@extends('layouts.app')

@section('content')
<div class="container">
<h2>{{ $article->title }}</h2>
<p>{{ $article->content }}</p>

<a href="{{ route('articles.edit', $article) }}" class="btn btn-info">Modifier</a>

<form method="POST" action="{{ route('articles.destroy', $article) }}" class="d-inline">
@csrf
@method('DELETE')
<button class="btn btn-danger">Supprimer</button>
</form>
</div>
@endsection
