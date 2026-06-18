<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usercontroller;
use App\Http\Middleware\Checkuser;


Route::get('/',[Usercontroller::class,'home']);
Route::get('findjobs',[Usercontroller::class,'findjobs']);
Route::get('findjobs/filter',[Usercontroller::class,'filterjobs']);

// If already logged in then cannot access
Route::middleware(['Checklogin'])->group(function () {

Route::view('login','layouts/login');
Route::view('register','layouts/register');

Route::post('register',[Usercontroller::class,'register']);
Route::post('login',[Usercontroller::class,'login']);
});

// If not logged in then cannot access
Route::middleware(['Checkuser'])->group(function () {
    Route::view('job-applied','layouts/job-applied');
    Route::view('saved-jobs','layouts/saved-job');
    Route::view('myaccount','layouts/myaccount');

    Route::get('account',[Usercontroller::class,'account']);
    Route::post('updateprofile',[Usercontroller::class,'updateprofile']);
    Route::post('updatepfp',[Usercontroller::class,'updatepfp']);
    Route::get('post-job',[Usercontroller::class,'postjob']);
    Route::post('post-job/save',[Usercontroller::class,'postjobsave']);
    Route::get('my-jobs',[Usercontroller::class,'myjobs']);
    Route::get('job-detail/{id}',[Usercontroller::class,'jobdetail']);
    Route::get('edit-job/{id}',[Usercontroller::class,'editjob']);
    Route::post('update-job',[Usercontroller::class,'updatejob']);
    Route::get('delete-job/{id}',[Usercontroller::class,'deletejob']);
    Route::get('apply-job/{id}',[Usercontroller::class,'applyjob']);

    Route::post('updatepassword',[Usercontroller::class,'updatepassword']);

    Route::get('logout',[Usercontroller::class,'logout']);
});