@extends('header');

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @session('status')
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endsession
                <div class="card">
                    <div class="card-header">
                        <h3>Show Category Details
                            <a href="{{ url('category') }}" class="btn btn-danger float-end">Back</a>
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name"><b> Name : </b></label>
                            <p>{{ $category->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label for="description"><b> Description : </b></label>
                            <p>{!! $category->description !!}</p>
                        </div>
                        <div class="mb-3">
                            <label for="status"><b>Status : </b></label>
                            {{ $category->status == 1 ? 'Visible' : 'Hidden' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
