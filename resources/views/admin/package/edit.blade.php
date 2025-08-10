@extends('admin.layout.app')
@section('content')

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Dashboard/Package/Add</h3>
        <h6 class="op-7 mb-2"></h6>
      </div>
      
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="card-title">Edit Package</div>
          </div>
          <form action="{{ route('admin.edit.package.store',$package->id) }}" method="POST" enctype="multipart/form-data">
            @method('put')
            @csrf
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 col-lg-4">
                <div class="form-group"> 
                    <label for="email2">Package Name</label>
                    <input type="text" class="form-control" id="Package_name" name="Package_name" value="{{$package->Package_name}}" placeholder="Enter Package Name" />
                    <small id="emailHelp2" class="form-text text-muted">We'll never share your email with anyone else.</small>
                  </div>
                  
                 

                  
                  <div class="form-group">
                    <label for="comment">About Package</label>
                    <textarea class="form-control" id="comment" rows="5" name="feature">{{$package->feature}}</textarea>
                  </div>

                </div>

                <div class="col-md-6 col-lg-4">
                <div class="form-group">
                    <label for="validity"></label>
                    <input type="text" class="form-control" id="validity" placeholder="Enter validity"  name="validity" value="{{$package->validity}}"   />
                    <small id="emailHelp2" class="form-text text-muted">We'll never share your email with anyone else.</small>
                  </div>
                  <div class="form-group form-inline">
                    <label for="Cost" class="col-md-3 col-form-label">Cost</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="Cost" name="cost" placeholder="cost"  value="{{$package->cost}}"  />
                    </div>
                  </div>
                  
                  
                  
                </div>

                <div class="col-md-6 col-lg-4">
                <div class="form-group form-inline">
                    <label for="Cost" class="col-md-3 col-form-label">Rate</label>
                    <div class="col-md-9 p-0">
                      <input type="text" class="form-control input-full" id="rate" name="rate" placeholder="Rate " value="{{$package->rate}}"   />
                    </div>
                  </div>
              </div>

              
            </div>

            <div class="card-action">
              <button type="submit" class="btn btn-success">Submit</button>
             
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@stop
