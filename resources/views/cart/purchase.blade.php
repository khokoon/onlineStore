@extends('layouts.app')

@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')
<div class="card">
    <div class="card-header">
        Purchase successful
    </div>
    <div class="card-body">
        <div class="alert alert-success" role="alert">
            Your purchase was successful!.
            <b>
                Order number: {{ $viewData["order"]->getId() }}.
            </b>

        </div>
    </div>
</div>
@endsection