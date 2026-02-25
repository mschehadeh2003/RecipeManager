@extends('layouts.app')

@section('content')

<h2 class="mb-4">All Recipes</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th width="300px">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recipes as $recipe)
            <tr>
                <td>{{ $recipe->name }}</td>
                <td>
                    <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-primary btn-sm">Edit</a>

                    <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="2">No recipes found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection