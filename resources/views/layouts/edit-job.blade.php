 @extends('layouts/accountbase')
 @section('pagename','Edit Job Details')
 @section('main')
 <div class="col-lg-9">
     <div class="card border-0 shadow mb-4 ">
         <form action="/update-job" method="post">
             @csrf
             <div class="card-body card-form p-4">
                 <h3 class="fs-4 mb-1">Edit Job Details</h3>
                 <div class="row">
                     <div class="col-md-6 mb-4">
                         <label for="" class="mb-2">Title<span class="req">*</span></label>
                         <input type="text" placeholder="Job Title" id="title" name="title" class="form-control"
                             value="{{ $job->title }}">
                     </div>
                     <div class="col-md-6  mb-4">
                         <label for="" class="mb-2">Category<span class="req">*</span></label>
                         <select name="category" id="category" class="form-control">
                             <option disabled>Select a Category</option>
                             @foreach($catagories as $c)
                             <option value="{{$c->id}}" {{ ($job->catagory == $c->catagory) ? 'selected':'' }}>{{ ucfirst($c->catagory) }}</option>
                             @endforeach
                         </select>
                     </div>
                 </div>

                 <div class="row">
                     <div class="col-md-6 mb-4">
                         <label for="" class="mb-2">Job Nature<span class="req">*</span></label>
                         <select class="form-select" name="job_nature">
                             @foreach($job_nature as $j)
                             <option value="{{ $j->id }}" {{ ($job->job_nature == $j->name) ? 'selected':'' }}>{{ ucfirst($j->name) }}</option>
                             @endforeach
                         </select>
                     </div>
                     <div class="col-md-6  mb-4">
                         <label for="" class="mb-2">Vacancy<span class="req">*</span></label>
                         <input type="number" min="1" placeholder="Vacancy" id="vacancy" name="vacancy"
                             class="form-control" value="{{ $job->vacancy }}">
                     </div>
                 </div>

                 <div class="row">
                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Salary</label>
                         <input type="text" placeholder="Salary" id="salary" name="salary" class="form-control"
                             value="{{ $job->salary }}">
                     </div>

                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Location<span class="req">*</span></label>
                         <input type="text" placeholder="location" id="location" name="location" class="form-control"
                             value="{{ $job->location }}">
                     </div>
                 </div>
                 <div class="mb-4">
                     <label for="" class="mb-2">Change Experience<span class="req">*</span></label>
                     <select name="experience" id="experience" class="form-control">
                         <!-- <option value="">Select Experience</option> -->
                         <option value="1" {{ ($job->experience == 1) ? 'selected':'' }} >1 Year</option>
                         <option value="2" {{ ($job->experience == 2) ? 'selected':'' }}>2 Years</option>
                         <option value="3" {{ ($job->experience == 3) ? 'selected':'' }}>3 Years</option>
                         <option value="4" {{ ($job->experience == 4) ? 'selected':'' }}>4 Years</option>
                         <option value="5" {{ ($job->experience == 5) ? 'selected':'' }}>5 Years</option>
                         <option value="6" {{ ($job->experience == 6) ? 'selected':'' }}>6 Years</option>
                         <option value="7" {{ ($job->experience == 7) ? 'selected':'' }}>7 Years</option>
                         <option value="8" {{ ($job->experience == 8) ? 'selected':'' }}>8 Years</option>
                         <option value="9" {{ ($job->experience == 9) ? 'selected':'' }}>9 Years</option>
                         <option value="10" {{ ($job->experience == 10) ? 'selected':'' }}>10 Years</option>
                         <option value="10+" {{ ($job->experience == '10+') ? 'selected':'' }}>10+ Years</option>
                     </select>
                 </div>

                 <div class="mb-4">
                     <label for="" class="mb-2">Description<span class="req">*</span></label>
                     <textarea class="form-control" name="description" id="description" cols="5" rows="5"
                         placeholder="Description">{{ $job->description }}</textarea>
                 </div>
                 <div class="mb-4">
                     <label for="" class="mb-2">Benefits</label>
                     <textarea class="form-control" name="benefits" id="benefits" cols="5" rows="5"
                         placeholder="Benefits">{{ $job->benefits }}</textarea>
                 </div>
                 <div class="mb-4">
                     <label for="" class="mb-2">Responsibility</label>
                     <textarea class="form-control" name="responsibility" id="responsibility" cols="5" rows="5"
                         placeholder="Responsibility">{{ $job->responsibility }}</textarea>
                 </div>
                 <div class="mb-4">
                     <label for="" class="mb-2">Qualifications</label>
                     <textarea class="form-control" name="qualifications" id="qualifications" cols="5" rows="5"
                         placeholder="Qualifications">{{ $job->qualifications }}</textarea>
                 </div>



                 <div class="mb-4">
                     <label for="" class="mb-2">Keywords<span class="req">*</span></label>
                     <input type="text" placeholder="keywords" id="keywords" name="keywords" class="form-control"
                         value="{{ $job->keywords }}">
                 </div>

                 <h3 class="fs-4 mb-1 mt-5 border-top pt-5">Company Details</h3>

                 <div class="row">
                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Name<span class="req">*</span></label>
                         <input type="text" placeholder="Company Name" id="company_name" name="company_name"
                             class="form-control" value="{{ $job->company_name }}">
                     </div>

                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Location</label>
                         <input type="text" placeholder="Location" id="location" name="company_location"
                             class="form-control" value="{{ $job->company_location }}">
                     </div>
                 </div>

                 <div class="mb-4">
                     <label for="" class="mb-2">Website</label>
                     <input type="text" placeholder="Website" id="website" name="website" class="form-control"
                         value="{{ $job->website }}">
                 </div>
             </div>
             <div class="card-footer  p-4">
                 <a class="btn btn-outline-dark me-2" href="/my-jobs" type="button">Cancel</a>
                 <button name="jobid" value="{{ $job->id }}" type="submit" class="btn btn-primary">Update Job</button>
             </div>
         </form>
     </div>
 </div>

 @endsection