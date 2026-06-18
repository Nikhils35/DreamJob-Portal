 @extends('welcome')
 @section('content')

 <section class="section-5">
     <div class="container my-5">
         <div class="py-lg-2">&nbsp;</div>
         <div class="row d-flex justify-content-center">
             <div class="col-md-5">
                 <div class="card shadow border-0 p-5">
                     <h1 class="h3">Login</h1>
                     @if (session('success'))
                     <div class="alert alert-success alert-dismissible fade show" role="alert">
                         {{ session('success') }}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                     @endif
                     @if (session('error'))
                     <div class="alert alert-danger alert-dismissible fade show" role="alert">
                         {{ session('error') }}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                     @endif
                     @error('user')
                     <div class="alert alert-danger alert-dismissible fade show" role="alert">
                         {{ $message }}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                     @enderror

                     <form action="login" method="post">
                         @csrf
                         <div class="mb-3">
                             <label for="" class="mb-2">Username<span class="text-danger">*</span></label>
                             <input type="text" name="name" id="name" class="form-control" placeholder="Enter Username">
                             @error('name')
                             <p class="text-danger text-end m-0" style="font-size:12px">{{ $message }}</p>
                             @enderror
                         </div>
                         <div class="mb-3">
                             <label for="" class="mb-2">Password<span class="text-danger">*</span></label>
                             <input type="password" name="password" id="name" class="form-control"
                                 placeholder="Enter Password">
                             @error('password')
                             <p class="text-danger text-end m-0" style="font-size:12px">{{ $message }}</p>
                             @enderror
                         </div>
                         <div class="justify-content-between d-flex">
                             <button class="btn btn-primary mt-2">Login</button>
                             <a href="#" class="mt-3">Forgot Password?</a>
                         </div>
                     </form>
                 </div>
                 <div class="mt-4 text-center">
                     <p>Do not have an account? <a href="/register">Register</a></p>
                 </div>
             </div>
         </div>
         <div class="py-lg-5">&nbsp;</div>
     </div>
 </section>
 @endsection