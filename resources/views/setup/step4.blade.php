@extends('setup.main')

@section('content')
<div class="row">
   <div class="col-12 text-center mt-3">
      <ul class="progressbar">
         <li class="active"><a href="/setup">Server Requirements</a></li>
         <li class="active"><a href="/setup/step-1">Settings</a></li>
         <li class="active"><a href="/setup/step-2">Database</a></li>
         <li class="active"><a href="/setup/step-3">Summary</a></li>
         <li class="active"><a href="/setup/step-4">Expiration Date</a></li>
      </ul>
   </div>
</div>

<div class="row mt-3 p-5">
   <div class="col-12">
      <form action="{{ route('setupStep4') }}" method="post">
         @csrf
         <div class="form-group">
            <label for="expiration_date">Expiration Date</label>
            <input type="date" class="form-control" id="expiration_date" name="expiration_date" placeholder="$" required>
         </div>

         <div class="row">
            <div class="col-12 col-md-6">
               <!-- Updated Previous Step Route -->
               <a href="/setup/step-3" class="btn btn-outline-danger mb-2"><i class="fa fa-angle-left"></i> Previous Step</a>
            </div>
            <div class="col-12 col-md-6">
               <button type="submit" class="btn btn-outline-danger mb-2 float-md-right">Next Step <i class="fa fa-angle-right"></i></button>
            </div>
         </div>
      </form>
   </div>
</div>
@endsection
