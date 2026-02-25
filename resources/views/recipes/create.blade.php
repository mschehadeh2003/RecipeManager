@extends('layouts.app')

@section('content')

<h2>Add New Recipe</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('recipes.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Ingredients</label>
        <textarea name="ingredients" class="form-control" rows="4">{{ old('ingredients') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Instructions</label>
        <textarea name="instructions" class="form-control" rows="4">{{ old('instructions') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Save Recipe</button>
    <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Cancel</a>

</form>

@endsection