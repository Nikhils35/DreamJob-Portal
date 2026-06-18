 @extends('welcome')
 @section('content')
<style>
        .bg-style {
            height: 500px;
            overflow: hidden;
        }
</style>
 <div id="carouselExampleAutoplaying" class="carousel slide bg-style" data-bs-ride="carousel" >
    <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
     <div class="carousel-inner">
         <div class="carousel-item active ">
             <section class="section-0 lazy d-flex bg-image-style dark align-items-center " class=""
                 data-bg="assets/images/banner5.jpg">
                 <div class="container ">
                     <div class="row">
                         <div class="col-12 col-xl-8">
                             <h1>Find your dream job</h1>
                             <p>Thounsands of jobs available.</p>
                             <div class="banner-btn mt-5"><a href="#" class="btn btn-primary mb-4 mb-sm-0">Explore
                                     Now</a></div>
                         </div>
                     </div>
                 </div>
             </section>
             <!-- <img src="{{ asset('assets/images/banner5.jpg') }}" class="d-block w-100" alt="..."> -->
         </div>
         <div class="carousel-item">
             <section class="section-0 lazy d-flex bg-image-style dark align-items-center " class=""
                 data-bg="{{ asset('assets/images/banner4.jpg') }}">
                 <div class="container">
                     <div class="row">
                         <div class="col-12 col-xl-8">
                             <h1>Technology Fields</h1>
                             <p>Thounsands of jobs available.</p>
                             <div class="banner-btn mt-5"><a href="#" class="btn btn-primary mb-4 mb-sm-0">Explore
                                     Now</a></div>
                         </div>
                     </div>
                 </div>
             </section>
         </div>
         <div class="carousel-item">
             <section class="section-0 lazy d-flex bg-image-style dark align-items-center " class=""
                 data-bg="{{ asset('assets/images/banner6.jpg') }}">
                 <div class="container">
                     <div class="row">
                         <div class="col-12 col-xl-8">
                             <h1>Build your Career</h1>
                             <p>Future preference...</p>
                             <div class="banner-btn mt-5"><a href="#" class="btn btn-primary mb-4 mb-sm-0">Explore
                                     Now</a></div>
                         </div>
                     </div>
                 </div>
             </section>
         </div>
     </div>
     <button style="z-index:2;max-width:100px" class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
         data-bs-slide="prev">
         <span class="carousel-control-prev-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Previous</span>
     </button>
     <button  style="z-index:2;max-width:100px" class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
         data-bs-slide="next">
         <span class="carousel-control-next-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Next</span>
     </button>
 </div>
 <!-- ------------------------------ -->
 <!-- <section class="section-0 lazy d-flex bg-image-style dark align-items-center " class=""
     data-bg="assets/images/banner5.jpg">
     <div class="container">
         <div class="row">
             <div class="col-12 col-xl-8">
                 <h1>Find your dream job</h1>
                 <p>Thounsands of jobs available.</p>
                 <div class="banner-btn mt-5"><a href="#" class="btn btn-primary mb-4 mb-sm-0">Explore Now</a></div>
             </div>
         </div>
     </div>
 </section> -->

 <section class="section-1 py-5 ">
     <div class="container">
         <div class="card border-0 shadow p-5">
             <div class="row">
                 <div class="col-md-3 mb-3 mb-sm-3 mb-lg-0">
                     <input type="text" class="form-control" name="search" id="search" placeholder="Keywords">
                 </div>
                 <div class="col-md-3 mb-3 mb-sm-3 mb-lg-0">
                     <input type="text" class="form-control" name="search" id="search" placeholder="Location">
                 </div>
                 <div class="col-md-3 mb-3 mb-sm-3 mb-lg-0">
                     <select name="category" id="category" class="form-control">
                         <option>Select a Category</option>
                         @foreach($catagories as $c)
                         <option value="{{$c->id}}">{{ ucfirst($c->catagory) }}</option>
                         @endforeach

                     </select>
                 </div>

                 <div class=" col-md-3 mb-xs-3 mb-sm-3 mb-lg-0">
                     <div class="d-grid gap-2">
                         <a href="jobs.html" class="btn btn-primary btn-block">Search</a>
                     </div>

                 </div>
             </div>
         </div>
     </div>
 </section>

 <section class="section-2 bg-2 py-5">
     <div class="container">
         <h2>Popular Categories</h2>
         <div class="row pt-5">
            @foreach($catagories as $c)
             <div class="col-lg-4 col-xl-3 col-md-6">
                 <div class="single_catagory">
                     <a href="jobs.html">
                         <h4 class="pb-2">{{ ucfirst($c->catagory) }}</h4>
                     </a>
                     <p class="mb-0"> <span>50</span> Available position</p>
                 </div>
             </div>
             @endforeach
         </div>
     </div>
 </section>

 <section class="section-3  py-5">
     <div class="container">
         <h2>Featured Jobs</h2>
         <div class="row pt-5">
             <div class="job_listing_area">
                 <div class="job_lists">
                     <div class="row">

                         @if($jobs->isNotEmpty())
                         @foreach($jobs as $job)
                         <div class="col-md-4">
                             <div class="card border-0 p-3 shadow mb-4">
                                 <div class="card-body">
                                     <h3 class="border-0 fs-5 pb-2 mb-0">{{$job->title}}</h3>
                                     <p>We are in need of a Web Developer for our company.</p>
                                     <div class="bg-light p-3 border">
                                         <p class="mb-0">
                                             <span class="fw-bolder"><i class="fa fa-map-marker"></i></span>
                                             <span class="ps-1">{{$job->location}}</span>
                                         </p>
                                         <p class="mb-0">
                                             <span class="fw-bolder"><i class="fa fa-clock-o"></i></span>
                                             <span class="ps-1">{{$job->name}}</span>
                                         </p>
                                         <p class="mb-0">
                                             <span class="fw-bolder"><i class="fa fa-usd"></i></span>
                                             <span class="ps-1">{{$job->salary}}</span>
                                         </p>
                                     </div>

                                     <div class="d-grid mt-3">
                                         <a href="/job-detail/{{$job->id}}" class="btn btn-primary btn-lg">Details</a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                         @endforeach
                         @endif

                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>

 <section class="section-3 bg-2 py-5">
     <div class="container">
         <h2>Latest Jobs</h2>
         <div class="row pt-5">
             <div class="job_listing_area">
                 <div class="job_lists">
                     <div class="row">

                         @if($letestjobs->isNotEmpty())
                         @foreach($letestjobs as $job)
                         <div class="col-md-4">
                             <div class="card border-0 p-3 shadow mb-4">
                                 <div class="card-body">
                                     <h3 class="border-0 fs-5 pb-2 mb-0">{{$job->title}}</h3>
                                     <p>We are in need of a Web Developer for our company.</p>
                                     <div class="bg-light p-3 border">
                                         <p class="mb-0">
                                             <span class="fw-bolder"><i class="fa fa-map-marker"></i></span>
                                             <span class="ps-1">{{$job->location}}</span>
                                         </p>
                                         <p class="mb-0">
                                             <span class="fw-bolder"><i class="fa fa-clock-o"></i></span>
                                             <span class="ps-1">{{$job->name}}</span>
                                         </p>
                                         <p class="mb-0">
                                             <span class="fw-bolder"><i class="fa fa-usd"></i></span>
                                             <span class="ps-1">{{$job->salary}}</span>
                                         </p>
                                     </div>

                                     <div class="d-grid mt-3">
                                         <a href="/job-detail/{{$job->id}}" class="btn btn-primary btn-lg">Details</a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                         @endforeach
                         @endif

                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>
 @endsection