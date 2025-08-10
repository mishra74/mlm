@extends('user.layout.app')
@section('content')

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Dashboards</h3>
        <h6 class="op-7 mb-2"></h6>
      </div>
      <div class="ms-md-auto py-2 py-md-0">
        <a href="#" class="btn btn-label-info btn-round me-2">KYC</a>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="card-title">User KYC</div>
          </div>
          <form action="{{ route('user.kyc.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 col-lg-4">
                <div class="form-group"> 
                    <label for="email2">Account Holder Name</label>
                    <input type="text" class="form-control" id="name" name="account_Name" placeholder="Enter Name" value="{{ $user?$user->account_Name:null }}" />
                  </div>
                  
                 

                  <div class="form-group form-inline">
                    <label for="phoneno" class="col-md-3 col-form-label">Account Number</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="phoneno" name="account_number" placeholder="What's App Number" value="{{ $user ? $user->account_number : '' }}" />
                    </div>
                  </div>

                 

                  

                 

                  

                  
                </div>

                <div class="col-md-6 col-lg-4">
                <div class="form-group">
                    <label for="email2">IFSC Code</label>
                    <input type="text" class="form-control" id="email2" placeholder="Enter IFSC Code" name="account_ifsc" value="{{ $user?$user->account_ifsc:null }}"  />
                    
                  </div>
                  <div class="form-group form-inline">
                    <label for="phone_no" class="col-md-3 col-form-label">Bank Name</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="phone_no" name="bank_name" placeholder="Back Name" value="{{ $user ? $user->bank_name : '' }}" />
                    </div>
                  </div>
                  

                
              </div>

              
            </div>

            <div class="card-action">
              <button type="submit" class="btn btn-success">Submit</button>
              <button type="reset" class="btn btn-danger">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@stop
