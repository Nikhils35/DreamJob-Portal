@extends('layouts/accountbase')
@section('pagename','Account Settings')
@section('main')
<div class="col-lg-9">
    <div class="card border-0 shadow mb-4">
        <form action="updateprofile" method="post">
            @csrf
            <div class="card-body  p-4">
                <h3 class="fs-4 mb-1">Update Profile</h3>
                <div class="mb-4">
                    <label for="" class="mb-2">Name<span class="req">*</span></label>
                    <input type="text" placeholder="Enter Name" name="name" class="form-control"
                        value="{{ session('user')->name }}">
                </div>
                <div class="mb-4">
                    <label for="" class="mb-2">Email<span class="req">*</span></label>
                    <input type="text" placeholder="Enter Email" class="form-control" name="email"
                        value="{{ session('user')->email }}">
                </div>
                <div class="mb-4">
                    <label for="" class="mb-2">Designation<span class="req">*</span></label>
                    <input type="text" placeholder="Designation" class="form-control" name="designation"
                        value="{{ session('user')->designation }}">
                </div>
                <div class="mb-4">
                    <label for="" class="mb-2">Mobile<span class="req">*</span></label>
                    <input type="text" placeholder="Mobile" class="form-control" name="mobile"
                        value="{{ session('user')->mobile }}">
                </div>
            </div>

            <div class="card-footer  p-4">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow mb-4">
        <form action="updatepassword" method="post">
            @csrf
            <div class="card-body p-4">
                <h3 class="fs-4 mb-1">Change Password</h3>
                @error('oldpassword')
                <p class="text-danger m-0">{{ $message }}</p>
                @enderror
                @error('newpassword')
                <p class="text-danger m-0">{{ $message }}</p>
                @enderror
                @error('confirmpassword')
                <p class="text-danger m-0">{{ $message }}</p>
                @enderror
                <div class="mb-4">
                    <label for="" class="mb-2">Old Password<span class="req">*</span></label>
                    <input type="password" placeholder="Old Password" class="form-control" name="oldpassword">
                </div>
                <div class="mb-4">
                    <label for="" class="mb-2">New Password<span class="req">*</span></label>
                    <input type="password" placeholder="New Password" class="form-control" name="newpassword">
                </div>
                <div class="mb-4">
                    <label for="" class="mb-2">Confirm new Password<span class="req">*</span></label>
                    <input type="password" placeholder="Confirm new Password" class="form-control"
                        name="confirmpassword">
                </div>
            </div>
            <div class="card-footer  p-4">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

@endsection