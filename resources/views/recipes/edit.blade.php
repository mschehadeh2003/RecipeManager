@extends('layouts.app')

@section('content')

<h2>Edit Recipe</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('recipes.update', $recipe->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ $recipe->name }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ $recipe->description }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Ingredients</label>
        <textarea name="ingredients" class="form-control" rows="4">{{ $recipe->ingredients }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Instructions</label>
        <textarea name="instructions" class="form-control" rows="4">{{ $recipe->instructions }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update Recipe</button>
    <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Cancel</a>

</form>

@endsection