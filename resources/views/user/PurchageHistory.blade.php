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
        <a href="#" class="btn btn-label-info btn-round me-2">Purchage History</a>
      </div>
    </div>
<!-- main body -->

<div class="card">
                  <div class="card-header">
                    <div class="card-title">Purchage History</div>
                  </div>
                  <div class="card-body">
                    
                    <table class="table table-striped mt-3">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Package Name</th>
                          <th scope="col">Block</th>
                          <th scope="col">Validity</th>
                          <th scope="col">Cost</th>
                           <th scope="col">Status</th>


                        </tr>
                      </thead>
                      <tbody>
                      @foreach($package as $item)
<tr>
  <td>1</td>
  <td>{{ $item->packages->Package_name }}</td>
  <td>{{ $item->packages->block }}</td>
  <td>{{ $item->validity }}</td>
  <td>&#8377;{{ $item->cost }}</td>
  @if($item->status==true)
    <td style="color: Green;">Approved</td>
    @else
<td style="color: #da8d22;">Waiting</td>
@endif
</tr>
@endforeach

                       
                      </tbody>
                    </table>
                   
                   
                   
                  </div>
                </div>
<!-- end Main Body -->
  </div>
</div>


@stop
