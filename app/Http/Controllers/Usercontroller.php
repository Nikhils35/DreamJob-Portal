<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Catagory;
use App\Models\Job;
use App\Models\Job_nature;
use App\Models\Job_application;
use App\Mail\JobNotificationEmail;

class Usercontroller extends Controller
{
    function home(){
        $catagories=Catagory::take(8)->get();
        $job_nature=Job_nature::get();
        $jobs=Job::Withjobnature()->orderBy('id','ASC')->take(6)->get();
        $letestjobs=Job::Withjobnature()->orderBy('id','DESC')->take(6)->get();
        return view('layouts/home',['catagories'=>$catagories,'jobs'=>$jobs,'letestjobs'=>$letestjobs]);
    }
    function findjobs(){
        return redirect('findjobs/filter');
    }
    function filterjobs(Request $r){
        if($r->sort == 'oldest'){
            $jobs=Job::Withjobnature()->orderBy('id','ASC')->take(9);
        }else{
            $jobs=Job::Withjobnature()->orderBy('id','DESC')->take(9);
        }

        if(!empty($r->keywords)){
            $jobs=$jobs->where('jobs.keywords', 'like', '%'.$r->keywords.'%');
        }
        if(!empty($r->location)){
            $jobs=$jobs->where('jobs.location', 'like', '%'.$r->location.'%');
        }
        if(!empty($r->category)){
            $jobs=$jobs->where('jobs.catagory_id',$r->category);
        }
        if(!empty($r->job_type)){
            // $a=implode(',',$r->job_type);
            $jobs=$jobs->whereIn('jobs.job_nature_id',$r->job_type);
        }
        if(!empty($r->experience)){
            $jobs=$jobs->where('jobs.experience', 'like', '%'.$r->experience.'%');
        }
        $jobs=$jobs->get();
        $catagories=Catagory::get();
        $job_nature=Job_nature::get();
        return view('layouts/jobs',['catagories'=>$catagories,'job_type'=>$job_nature,'jobs'=>$jobs]);
    }
    function register(Request $r){
        $valid=$r->validate([
            'name'=>'required',
            'email'=>'required | email | unique:users,email',
            'password'=>'required',
            'confirmpass'=>'required | same:password'
        ]);
        $insert=User::insert([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>$r->password
        ]);
        if($insert){
            return redirect('login')->with('success','Registered successfully.');
        }else{
            return redirect('register');
        }
    }

    function login(Request $r){
        $valid=$r->validate([
            'name'=>'required',
            'password'=>'required'
        ]);
        $data=User::where([
            'name'=>$r->name,
            'password'=>$r->password
        ])->first();
        if($data){
            Session::put([
                'user'=>$data
            ]);
            return redirect('/')->with('success','Login Successfully');
        }else{
            $valid=$r->validate([
                'user'=>'required'
            ],[
                'user.required'=>'User does not exists'
            ]);
        }
    }

    function logout(){
        // Session::flush();
        Session::forget('user');
        return redirect('login')->with('success','Logged out successfully');
    }

    function account(){
        return view('layouts/account');
    }

    function updateprofile(Request $r){
        $valid=$r->validate([
            'name'=>"required",
            'email'=>"required | email",
        ]);
        $userid=Session::get('user.id');
        $update=User::where('id',$userid)->update([
            'name'=>$r->name,
            'email'=>$r->email,
            'designation'=>$r->designation,
            'mobile'=>$r->mobile,
        ]);
        if($update){
            $user=User::where('id',$userid)->first();
            Session::put('user',$user);
            return redirect('account')->with('success','Profile updated successfully.');
        }else{
            return redirect('account')->with('error','Something went wrong.');
        }
    }
    function updatepassword(Request $r){
        $oldpass=Session::get('user.password');
        $valid=$r->validate([
            'oldpassword'=>"required | same:$oldpass",
            'newpassword'=>"required",
            'confirmpassword'=>"required | same:newpassword",
        ],[
           'oldpassword.same'=>"Incorrect old password",
            'confirmpassword.same'=>"New password & confirm password are different"
        ]);
        $userid=Session::get('user.id');
        $update=User::where('id',$userid)->update([
            'password'=>$r->newpassword,
        ]);
        if($update){
            return redirect('account')->with('success','Password updated successfully.');
        }else{
            return redirect('account')->with('error','Something went wrong.');
        }
    }

    function updatepfp(Request $r){
        $valid=$r->validate([
            'profileimage'=>"required | mimes:jpg,png,jpeg | max:2048",
            ]);
        $userid=Session::get('user.id');
        $imageName=time().'.'.$r->profileimage->extension();
        $r->profileimage->move(public_path('assets/images/profile_pic'),$imageName);
        $update=User::where('id',$userid)->update([
            'profile_pic'=>$imageName,
        ]);
        if($update){
            $user=User::where('id',$userid)->first();
            Session::put('user',$user);
            return redirect('account')->with('success','Profile image updated successfully.');
        }else{
            return redirect('account')->with('error','Something went wrong.');
        }
    }

    function postjob(){
        $catagories=Catagory::get();
        $job_nature=Job_nature::get();
        return view("layouts/post-job",['catagories'=>$catagories,'job_nature'=>$job_nature]);
    }
    function postjobsave(Request $r){
         $valid=$r->validate([
            'title'=>'required',
            'category'=>'required',
            'job_nature'=>'required',
            'vacancy'=>'required',
            'salary'=>'required',
            'location'=>'required',
            'description'=>'required',
            'benefits'=>'required',
            'responsibility'=>'required',
            'qualifications'=>'required',
            'keywords'=>'required',
            'experience'=>'required',
            'company_name'=>'required',
            'company_location'=>'required',
            'website'=>'required',
         ]);
        $userid=Session::get('user.id');
        $insert=Job::insert([
            'title'=>$r->title,
            'catagory_id'=>$r->category,
            'job_nature_id'=>$r->job_nature,
            'creator_id'=>$userid,
            'vacancy'=>$r->vacancy,
            'salary'=>$r->salary,
            'location'=>$r->location,
            'description'=>$r->description,
            'benefits'=>$r->benefits,
            'responsibility'=>$r->responsibility,
            'qualifications'=>$r->qualifications,
            'keywords'=>$r->keywords,
            'experience'=>$r->experience,
            'company_name'=>$r->company_name,
            'company_location'=>$r->company_location,
            'website'=>$r->website,
        ]);
        if($insert){
            return redirect('my-jobs')->with('success','job saved');
        }else{
            return redirect('my-jobs')->with('error','Something went wrong');
        }
    }

    function myjobs(){
        $userid=Session::get('user.id');
        $my_jobs=Job::WithJobnature()->where('jobs.creator_id',$userid)->get();
        return view('layouts/my-jobs',['my_jobs'=>$my_jobs]);
    }
    function jobdetail($id){
        $job=Job::WithJobnature()->where('jobs.id',$id)->first();
        return view('layouts/job-detail',['job'=>$job]);
    }
    function editjob($id){
        $catagories=Catagory::get();
        $job_type=Job_nature::get();
        $job=Job::where('id',$id)->first();
        return view('layouts/edit-job',['job'=>$job,'catagories'=>$catagories,'job_nature'=>$job_type]);
    }
    function updatejob(Request $r){
        $valid=$r->validate([
            'title'=>'required',
            'category'=>'required',
            'job_nature'=>'required',
            'vacancy'=>'required',
            'salary'=>'required',
            'location'=>'required',
            'description'=>'required',
            'benefits'=>'required',
            'responsibility'=>'required',
            'qualifications'=>'required',
            'keywords'=>'required',
            'experience'=>'required',
            'company_name'=>'required',
            'company_location'=>'required',
            'website'=>'required',
        ]);

        $update=Job::where('id',$r->jobid)->update([
            'title'=>$r->title,
            'catagory_id'=>$r->category,
            'job_nature_id'=>$r->job_nature,
            'vacancy'=>$r->vacancy,
            'salary'=>$r->salary,
            'location'=>$r->location,
            'description'=>$r->description,
            'benefits'=>$r->benefits,
            'responsibility'=>$r->responsibility,
            'qualifications'=>$r->qualifications,
            'keywords'=>$r->keywords,
            'experience'=>$r->experience,
            'company_name'=>$r->company_name,
            'company_location'=>$r->company_location,
            'website'=>$r->website,
        ]);
        if($update){
            return redirect('my-jobs')->with('success','Job Updated successfuly.');
        }else{
            return redirect('my-jobs')->with('error','Something went wrong.');
        }
    }


    function deletejob($id){
        $delete=Job::where('id',$id)->delete();
        if($delete){
            return redirect('my-jobs')->with('success','Job Deleted successfuly.');
        }else{
            return redirect('my-jobs')->with('error','Something went wrong.');
        }
    }

    function applyjob($job_id){
        $user_id=Session::get('user.id');
        $employer_id=Job::where('id',$job_id)->first('creator_id');
        $employer_id=$employer_id->creator_id;
        if($user_id == $employer_id){
            return redirect()->back()->with('error','You can not apply your own Job.');
        }
        $insert=Job_application::insert([
            'job_id'=>$job_id,
            'user_id'=>$user_id,
            'employer_id'=>$employer_id,
        ]);
        if($insert){
            // send notification email to employer
            $employer=User::where('id',$employer_id)->first();
            $user=Session::get('user');
            $job=Job::where('id',$job_id)->first();
            $mailData=[
                'employer'=>$employer,
                'user'=>$user,
                'job'=>$job
            ];
            Mail::to($employer->email)->send(new JobNotificationEmail($mailData));
            return redirect('job-detail/'.$job_id)->with('success','Applied successfully for this Job.');
        }else{
            return redirect('job-detail/'.$job_id)->with('error','Something went wrong.');
        }
    }

    
}