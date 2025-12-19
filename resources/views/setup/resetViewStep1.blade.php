@extends('setup.main')
@section('content')
    <div class="row mt-3 p-5 d-block" id="content">
        <div class="loader d-none">Loading...</div>
        <form action="{{route('resetSystem')}}" method="post">
        @csrf
            <div class="col-12 d-flex justify-content-center">
                <button class="btn btn-success" id="update_db"> Reset Database</button>
            </div>
        </form>
    </div>

</div>
@endsection
