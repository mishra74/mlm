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
                          <th scope="col">User Id</th>
                          <th scope="col">Validity</th>
                          <th scope="col">Cost</th>
                          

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
  
</tr>
@endforeach

                       
                      </tbody>
                    </table>
                   {{ $purchages->links('pagination::bootstrap-5') }}  {{-- for Bootstrap 5 --}}
                   
                   
                  </div>
                </div>
<!-- end Main Body -->
  </div>
</div>


@stop
