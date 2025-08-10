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
        <a href="#" class="btn btn-label-info btn-round me-2">Packages</a>
      </div>
    </div>
<!-- main body -->

<div class="card">
                  <div class="card-header">
                    <div class="card-title">Packages</div>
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
                          <th scope="col">Action</th>

                        </tr>
                      </thead>
                      <tbody>
                      @foreach($package as $item)
<tr>
  <td>1</td>
  <td>{{ $item->Package_name }}</td>
  <td>{{ $item->block }}</td>
  <td>{{ $item->validity }}</td>
  <td>&#8377;{{ $item->cost }}</td>
  <td><button class="btn btn-primary" onclick="purchagerequest({{$item->id}})">Select Package</button></td>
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
<script>
  function purchagerequest(id) {
    $.ajax({
      url: "{{route('package.select')}}", // replace with your actual route
      type: 'POST',
      data: {
        id: id,
        _token: '{{ csrf_token() }}' // important for Laravel CSRF protection
      },
      success: function(response) {
        // Handle success response
        console.log('Purchase request successful:', response);
        alert('Purchase request submitted successfully!');
      },
      error: function(xhr, status, error) {
        // Handle error response
        console.error('Error:', error);
        alert('Failed to submit purchase request.');
      }
    });
  }
</script>

@stop
