@extends('layouts.app')

@section('content')
<div class="container">
<form method="POST" action="{{ route('articles.store') }}">
@csrf

<input name="title" class="form-control mb-2" placeholder="Titre">
<textarea name="content" class="form-control mb-2" placeholder="Contenu"></textarea>

<button class="btn btn-success">Publier</button>
</form>
</div>
@endsection
