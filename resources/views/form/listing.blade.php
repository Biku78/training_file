@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>All Data </h2>
        <a href="" class="btn btn-primary">Add</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>sl.no</th>
                <th>unique_id</th>
                <th>name</th>
                <th>age</th>
                <th>date_of_birth</th>
                <th>email</th>
                <th>mobile_no</th>


            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>  
            </tr>
            @endforeach
        </tbody>
        
    </table>
@endsection