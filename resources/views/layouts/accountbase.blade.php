@extends('welcome')
@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/myaccount">Home</a></li>
                        <li class="breadcrumb-item active">
                            @yield('pagename')
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                <div class="card border-0 shadow mb-4 p-3">
                    <div class="s-body text-center mt-3">
                        @if(session('user')->profile_pic)
                        <img src="{{ asset('assets/images/profile_pic/'.session('user')->profile_pic) }}" alt="avatar" class="rounded-circle img-fluid pfp" style="width: 150px;height:150px;">
                        @else
                        <img src="{{ asset('assets/images/avatar7.png') }}" alt="avatar"
                            class="rounded-circle img-fluid" style="width: 150px;">
                        @endif

                        <h5 class="mt-3 pb-0">{{ ucfirst(session('user')->name) }}</h5>
                        <p class="text-muted mb-1 fs-6">Full Stack Developer</p>
                        <div class="d-flex justify-content-center mb-2">
                            <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button"
                                class="btn btn-primary">Change Profile Picture</button>
                        </div>
                    </div>
                </div>
                <div class="card account-nav border-0 shadow mb-4 mb-lg-0">
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush ">
                            <li class="list-group-item d-flex justify-content-between p-0">
                                <a class="p-3 w-100 h-100" href="/account">Account Settings</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-0">
                                <a class="p-3 w-100 h-100" href="/post-job">Post a Job</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-0">
                                <a class="p-3 w-100 h-100" href="/my-jobs">My Jobs</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-0">
                                <a class="p-3 w-100 h-100" href="/job-applied">Jobs Applied</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-0">
                                <a class="p-3 w-100 h-100" href="/saved-jobs">Saved Jobs</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between 
                            align-items-center p-0">
                                <a class="p-3 w-100 h-100" href="/logout">Logout</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            @yield('main')
        </div>
    </div>
</section>
<!-- --------------------- -->
 <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pb-0" id="exampleModalLabel">Change Profile Picture</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        @error('profileimage')
        <div class="alert alert-danger mx-3">
            {{ $message }}
        </div>
        @enderror
      <div class="modal-body">
        <form action="/updatepfp" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Profile Image</label>
                <input type="file" class="form-control" id="image"  name="profileimage">
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary mx-3">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
            
        </form>
      </div>
    </div>
  </div>
</div>
@endsection