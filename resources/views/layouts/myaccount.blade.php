@extends('layouts/accountbase')
@section('pagename','My Account')
@section('main')
<div class="col-lg-9">
    <div class="card border-0 shadow mb-4">
        <div class="card-body  p-4">
            <h3 class="fs-4 mb-1">My Profile</h3>
            <div class="mb-4">
                <label for="" class="mb-2">Name</label>
                <div type="text" placeholder="Enter Name" name="name" class="form-control">
                    {{ session('user')->name }}
                </div>
            </div>
            <div class="mb-4">
                <label for="" class="mb-2">Email</label>
                <div type="text" placeholder="Enter Email" class="form-control" name="email">
                    {{ session('user')->email }}
                </div>
            </div>
            <div class="mb-4">
                <label for="" class="mb-2">Designation</label>
                <div type="text" placeholder="Designation" class="form-control" name="designation">
                    {{ session('user')->designation }}
                </div>
            </div>
            <div class="mb-4">
                <label for="" class="mb-2">Mobile</label>
                <div type="text" placeholder="Mobile" class="form-control" name="mobile">
                    {{ session('user')->mobile }}
                </div>
            </div>
        </div>

        <div class="card-footer  p-4">
            <a href="/account" class="btn btn-primary">Update Profile</a>
        </div>
    </div>
</div>

@endsection