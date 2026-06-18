 @extends('layouts/accountbase')
 @section('pagename','Post a Job')
 @section('main')
 <div class="col-lg-9">
     <div class="card border-0 shadow mb-4 ">
         <form action="post-job/save" method="post">
            @csrf
             <div class="card-body card-form p-4">
                 <h3 class="fs-4 mb-1">Job Details</h3>
                 <div class="row">
                     <div class="col-md-6 mb-4">
                         <label for="" class="mb-2">Title<span class="req">*</span></label>
                         <input type="text" placeholder="Job Title" id="title" name="title" class="form-control" value="{{ old('title') }}">
                         @error('title')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#title{border:1px solid red}</style>
                         @enderror
                     </div>
                     <div class="col-md-6  mb-4">
                         <label for="" class="mb-2">Category<span class="req">*</span></label>
                         <select name="category" id="category" class="form-control">
                             <option value="">Select a Category</option>
                            @foreach($catagories as $c)
                             <option value="{{$c->id}}">{{ ucfirst($c->catagory) }}</option>
                            @endforeach
                         </select>
                            @error('category')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#category{border:1px solid red}</style>
                         @enderror
                     </div>
                 </div>

                 <div class="row">
                     <div class="col-md-6 mb-4">
                         <label for="" class="mb-2">Job Nature<span class="req">*</span></label>
                         <select class="form-select" name="job_nature" id="job-nature">
                             <option value="">Select Job Type</option>
                            @foreach($job_nature as $j)
                             <option value="{{ $j->id }}">{{ ucfirst($j->name) }}</option>
                            @endforeach
                         </select>
                            @error('job_nature')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#job-nature{border:1px solid red}</style>
                         @enderror
                     </div>
                     <div class="col-md-6  mb-4">
                         <label for="" class="mb-2">Vacancy<span class="req">*</span></label>
                         <input type="number" min="1" placeholder="Vacancy" id="vacancy" name="vacancy"
                             class="form-control" value="{{ old('vacancy') }}">
                             @error('vacancy')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#vacancy{border:1px solid red}</style>
                         @enderror
                     </div>
                 </div>

                 <div class="row">
                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Salary</label>
                         <input type="text" placeholder="Salary" id="salary" name="salary" class="form-control" value="{{ old('salary') }}">
                         @error('salary')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#salary{border:1px solid red}</style>
                         @enderror
                     </div>

                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Location<span class="req">*</span></label>
                         <input type="text" placeholder="location" id="location" name="location" class="form-control" value="{{ old('location') }}">
                         @error('location')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#location{border:1px solid red}</style>
                         @enderror
                     </div>
                 </div>
                 <div class="mb-4">
                        <label for="" class="mb-2">Experience<span class="req">*</span></label>
                        <select name="experience" id="experience" class="form-control">
                            <option value="">Select Experience</option>
                            <option value="1">1 Year</option>
                            <option value="2">2 Years</option>
                            <option value="3">3 Years</option>
                            <option value="4">4 Years</option>
                            <option value="5">5 Years</option>
                            <option value="6">6 Years</option>
                            <option value="7">7 Years</option>
                            <option value="8">8 Years</option>
                            <option value="9">9 Years</option>
                            <option value="10">10 Years</option>
                            <option value="10+">10+ Years</option>
                        </select>
                        @error('experience')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#experience{border:1px solid red}</style>
                         @enderror
                    </div>

                 <div class="mb-4">
                     <label for="" class="mb-2">Description<span class="req">*</span></label>
                     <textarea class="form-control" name="description" id="description" cols="5" rows="5"
                         placeholder="Description">{{ old('description') }}</textarea>
                         @error('description')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#description{border:1px solid red}</style>
                         @enderror
                 </div>
                 <div class="mb-4">
                     <label for="" class="mb-2">Benefits</label>
                     <textarea class="form-control" name="benefits" id="benefits" cols="5" rows="5"
                         placeholder="Benefits">{{ old('benefits') }}</textarea>
                         @error('benefits')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#benefits{border:1px solid red}</style>
                         @enderror
                 </div>
                 <div class="mb-4">
                     <label for="" class="mb-2">Responsibility</label>
                     <textarea class="form-control" name="responsibility" id="responsibility" cols="5" rows="5" placeholder="Responsibility">{{ old('responsibility') }}</textarea>
                     @error('responsibility')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#responsibility{border:1px solid red}</style>
                         @enderror
                 </div>
                 <div class="mb-4">
                     <label for="" class="mb-2">Qualifications</label>
                     <textarea class="form-control" name="qualifications" id="qualifications" cols="5" rows="5" placeholder="Qualifications">{{ old('qualifications') }}</textarea>
                     @error('qualifications')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#qualifications{border:1px solid red}</style>
                         @enderror
                 </div>



                 <div class="mb-4">
                     <label for="" class="mb-2">Keywords<span class="req">*</span></label>
                     <input type="text" placeholder="keywords" id="keywords" name="keywords" class="form-control" value="{{ old('keywords') }}">
                     @error('keywords')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#keywords{border:1px solid red}</style>
                         @enderror
                 </div>

                 <h3 class="fs-4 mb-1 mt-5 border-top pt-5">Company Details</h3>

                 <div class="row">
                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Name<span class="req">*</span></label>
                         <input type="text" placeholder="Company Name" id="company_name" name="company_name" class="form-control" value="{{ old('company_name') }}">
                         @error('company_name')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#company_name{border:1px solid red}</style>
                         @enderror
                     </div>

                     <div class="mb-4 col-md-6">
                         <label for="" class="mb-2">Location</label>
                         <input type="text" placeholder="Location" id="location" name="company_location" class="form-control" value="{{ old('company_location') }}">
                         @error('company_location')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#location{border:1px solid red}</style>
                         @enderror
                     </div>
                 </div>

                 <div class="mb-4">
                     <label for="" class="mb-2">Website</label>
                     <input type="text" placeholder="Website" id="website" name="website" class="form-control" value="{{ old('website') }}">
                    @error('website')
                            <p class="w-100 text-danger text-end m-0 p-0" style="font-size:14px">{{ $message }}</p>
                            <style>#website{border:1px solid red}</style>
                         @enderror
                 </div>
             </div>
             <div class="card-footer  p-4">
                 <button type="submit" class="btn btn-primary">Save Job</button>
             </div>
         </form>
     </div>
 </div>

 @endsection