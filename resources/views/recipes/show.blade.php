@extends('layouts.app')

@section('content')

<div class="row mb-4">
    <div class="col-md-8">
        <h2>{{ $recipe->name }}</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Description</h5>
        <p class="card-text">{{ $recipe->description }}</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Ingredients</h5>
            </div>
            <div class="card-body">
                <p style="white-space: pre-wrap;">{{ $recipe->ingredients }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Instructions</h5>
            </div>
            <div class="card-body">
                <p style="white-space: pre-wrap;">{{ $recipe->instructions }}</p>
            </div>
        </div>
    </div>
</div>

@endsection
