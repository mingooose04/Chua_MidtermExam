@extend('layouts.content')

@section('title, 'home')

@section('content')

<div class="">
    <h1>Laravel Features</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Feature Name</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>
            @foreach($features as $feature)
            <tr>
                <td>{{ $feature->id}}</td>
                <td>{{ $feature->feature_name}}</td>
                <td>{{ $feature->feature_description}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection