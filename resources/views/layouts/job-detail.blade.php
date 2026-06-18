 @extends('welcome')
 @section('content')

 <section class="section-4 bg-2">
     <div class="container pt-5">
         <div class="row">
             <div class="col">
                 <nav aria-label="breadcrumb"
                     class=" rounded-3 p-3 d-flex w-100 justify-content-between align-items-center">
                     <ol class="breadcrumb mb-0">
                         <li class="breadcrumb-item"><a href="/my-jobs"><i class="fa fa-arrow-left"
                                     aria-hidden="true"></i> &nbsp;Back to Jobs</a></li>
                     </ol>
                     @if (session('success'))
                     <div class="alert alert-success alert-dismissible fade show m-0" role="alert">
                         {{ session('success') }}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                     @endif
                     @if (session('error'))
                     <div class="alert alert-danger alert-dismissible fade show m-0" role="alert">
                         {{ session('error') }}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                     @endif
                 </nav>
             </div>
         </div>
     </div>
     <div class="container job_details_area">
         <div class="row pb-5">
             <div class="col-md-8">
                 <div class="card shadow border-0">
                     <div class="job_details_header">
                         <div class="single_jobs white-bg d-flex justify-content-between">
                             <div class="jobs_left d-flex align-items-center">

                                 <div class="jobs_conetent">
                                     <a href="#">
                                         <h4>{{$job->title}}</h4>
                                     </a>
                                     <div class="links_locat d-flex align-items-center">
                                         <div class="location">
                                             <p> <i class="fa fa-map-marker"></i> {{$job->location}}</p>
                                         </div>
                                         <div class="location">
                                             <p> <i class="fa fa-clock-o"></i> {{$job->name}}</p>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="jobs_right">
                                 <div class="apply_now">
                                     <a class="heart_mark" href="#"> <i class="fa fa-heart-o"
                                             aria-hidden="true"></i></a>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="descript_wrap white-bg">
                         <div class="single_wrap">
                             <h4>Job description</h4>
                             <p>{{$job->description}}</p>
                         </div>
                         <div class="single_wrap">
                             <h4>Responsibility</h4>
                             <ul>
                                 <li>{{$job->responsibility}}.</li>
                             </ul>
                         </div>
                         <div class="single_wrap">
                             <h4>Qualifications</h4>
                             <ul>
                                 <li>{{$job->qualifications}}</li>
                             </ul>
                         </div>
                         <div class="single_wrap">
                             <h4>Benefits</h4>
                             <p>{{$job->benefits}}</p>
                         </div>
                         <div class="border-bottom"></div>
                         <div class="pt-3 text-end">
                             <a href="#" class="btn btn-secondary">Save</a>
                             <button onclick="applyjob({{$job->id}})" class="btn btn-primary">Apply</button>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="col-md-4">
                 <div class="card shadow border-0">
                     <div class="job_sumary">
                         <div class="summery_header pb-1 pt-4">
                             <h3>Job Summery</h3>
                         </div>
                         <div class="job_content pt-3">
                             <ul>
                                 <li>Published on: <span> {{$job->created_at}}</span></li>
                                 <li>Vacancy: <span> {{$job->vacancy}} Position</span></li>
                                 <li>Salary: <span> {{$job->salary}}</span></li>
                                 <li>Location: <span> {{$job->location}}</span></li>
                                 <li>Job Nature: <span> {{$job->name}}</span></li>
                             </ul>
                         </div>
                     </div>
                 </div>
                 <div class="card shadow border-0 my-4">
                     <div class="job_sumary">
                         <div class="summery_header pb-1 pt-4">
                             <h3>Company Details</h3>
                         </div>
                         <div class="job_content pt-3">
                             <ul>
                                 <li>Name: <span>{{$job->company_name}}</span></li>
                                 <li>Locaion: <span>{{$job->company_location}}</span></li>
                                 <li>Webite: <span>{{$job->website}}</span></li>
                             </ul>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>

 <script>
    function applyjob(id){
    if (confirm('Are you sure you want to apply for this Job?')) {
        window.location.href = '/apply-job/' + id;
    }
    }
 </script>
 @endsection