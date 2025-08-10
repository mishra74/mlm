@extends('admin.layout.app')
@section('content')

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Dashboards</h3>
        <h6 class="op-7 mb-2"></h6>
      </div>
      <div class="ms-md-auto py-2 py-md-0">
        <a href="#" class="btn btn-label-info btn-round me-2">Profile</a>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="card-title">User Details</div>
          </div>
          <form action="{{ route('user.profile.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 col-lg-4">
                <div class="form-group">
                    <label for="email2">Name</label>
                    <input type="text" class="form-control" id="name" placeholder="Enter Email" value="{{ $user?$user->name:$mainuer->name }}" />
                    <small id="emailHelp2" class="form-text text-muted">We'll never share your email with anyone else.</small>
                  </div>
                  
                 

                  <div class="form-group form-inline">
                    <label for="phoneno" class="col-md-3 col-form-label">What's app Number</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="phoneno" name="whats_app_no" placeholder="What's App Number" value="{{ $user ? $user->whats_app_no : '' }}" readonly />
                    </div>
                  </div>

                 

                  

                  <div class="form-group">
                    <label>Gender</label><br />
                    <div class="d-flex">
                      <div class="form-check me-3">
                        <input class="form-check-input" type="radio" name="gender" id="gender_male" value="Male" {{ $user && $user->gender == 'Male' ? 'checked' : '' }} />
                        <label class="form-check-label" for="gender_male">Male</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="gender_female" value="Female" {{ $user && $user->gender == 'Female' ? 'checked' : '' }} />
                        <label class="form-check-label" for="gender_female">Female</label>
                      </div>
                    </div>
                  </div>

                  

                  <div class="form-group">
                    <label for="comment">Address</label>
                    <textarea class="form-control" id="comment" rows="5" name="address">{{$user?$user->address:null}}</textarea>
                  </div>

                </div>

                <div class="col-md-6 col-lg-4">
                <div class="form-group">
                    <label for="email2">Email Address</label>
                    <input type="email" class="form-control" id="email2" placeholder="Enter Email" value="{{ $mainuer->email }}" readonly />
                    <small id="emailHelp2" class="form-text text-muted">We'll never share your email with anyone else.</small>
                  </div>
                  <div class="form-group form-inline">
                    <label for="phone_no" class="col-md-3 col-form-label">Phone Number</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="phone_no" name="phone_no" placeholder="Phone Number" value="{{ $user ? $user->phone_no : '' }}" />
                    </div>
                  </div>
                  <div class="form-group">
                <label class="form-label">Image Profile</label>
                <div class="row">
                  <div class="col-6 col-sm-4">
                    <label class="imagecheck mb-4">
                      <input name="profile" type="file" value="1" class="imagecheck-input" />
                      <figure class="imagecheck-figure">
                        <img src="{{$user?$user->profile:null}}" alt="title" class="imagecheck-image" />
                      </figure>
                    </label>
                  </div>
                  
                </div>
              </div>
                  
                  
                </div>

                <div class="col-md-6 col-lg-4">
                <div class="form-group">
                    <label for="userid">User Id</label>
                    <input type="text" class="form-control" name="user_id" id="userid" placeholder="Enter Email" value="{{ $mainuer->user_id }}" readonly />
                    <small id="emailHelp2" class="form-text text-muted">We'll never share your email with anyone else.</small>
                  </div>
                  <div class="form-group form-inline">
                    <label for="city" class="col-md-3 col-form-label">City</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="city" placeholder="City" value="{{ $user ? $user->city : '' }}"  />
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="exampleFormControlFile1">Example file input</label>
                    <input type="file" class="form-control-file" id="exampleFormControlFile1" name="profile" />
                  </div>
<h1>KYC Details</h1>
<div class="form-group form-inline">
                    <label for="city" class="col-md-3 col-form-label">Account Holder Name</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="city" placeholder="City" value="{{ $kyc ? $kyc->account_Name : '' }}"  />
                    </div>
                  </div>
<div class="form-group form-inline">
                    <label for="city" class="col-md-3 col-form-label">Account Number</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="city" placeholder="City" value="{{ $kyc ? $kyc->account_number : '' }}"  />
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label for="city" class="col-md-3 col-form-label">IFCS Code</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="city" placeholder="City" value="{{ $kyc ? $kyc->account_ifsc : '' }}"  />
                    </div>
                  </div>
<div class="form-group form-inline">
                    <label for="city" class="col-md-3 col-form-label">Bank Name</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="city" placeholder="City" value="{{ $kyc ? $kyc->bank_name : '' }}"  />
                    </div>
                  </div>
              </div>

              
            </div>

            
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@stop
