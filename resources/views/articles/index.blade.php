@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('articles.create') }}" class="btn btn-primary mb-3">
        + Nouvel article
    </a>

    @foreach($articles as $article)
        <div class="card mb-2">
            <div class="card-body">
                <h5>{{ $article->title }}</h5>
                <a href="{{ route('articles.show', $article) }}">Voir</a>
            </div>
        </div>
    @endforeach

    {{ $articles->links() }}
</div>
@endsection
