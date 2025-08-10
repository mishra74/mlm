@extends('admin.layout.app')
@section('content')

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Dashboards/Purchage Request</h3>
        <h6 class="op-7 mb-2"></h6>
      </div>
      
    </div>
<!-- main body -->

<div class="card">
                  <div class="card-header">
                    <div class="card-title">Purchage Request</div>
                  </div>
                  <div class="card-body">
                    
                    <div class="table-responsive">
                    <table class="table table-striped mt-3">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">User Id</th>

                          <th scope="col">Package Name</th>
                          <th scope="col">Rate</th>
                          <th scope="col">Validity</th>
                          <th scope="col">Cost</th>
                          <th scope="col">Action</th>

                        </tr>
                      </thead>
                      <tbody>
                        @php
                        $i=1
                        @endphp
                        @foreach($purchages  as $item)
                                 
<tr>
  <td>{{$i++}}</td>
  <td>{{ $item->user_id }}</td>
  <td>{{ $item->packages->Package_name }}</td>
  <td>{{ $item->packages->rate }}</td>
  <td>{{ $item->packages->validity }}</td>
  <td>&#8377;{{ $item->cost }}</td>
  @if($item->status==true)
  <td><button class="btn btn-primary" >Approved</button></td>
  @else
  <td><button class="btn btn-primary" onclick="purchagerequest({{$item->id}})">Waiting for approve</button></td>
  @endif
</tr>
@endforeach

                       
                      </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
{{ $purchages->links('pagination::bootstrap-5') }}  {{-- for Bootstrap 5 --}}

  </div>
                    </div>
                   
                   
                  </div>
                </div>
<!-- end Main Body -->
  </div>
</div>
<script>
  function purchagerequest(id) {
    $.ajax({
      url: "{{route('admin.approvepurchage')}}", // replace with your actual route
      type: 'POST',
      data: {
        id: id,
        _token: '{{ csrf_token() }}' // important for Laravel CSRF protection
      },
      success: function(response) {
        // Handle success response
        console.log('Purchase request successful:', response);
        alert('Purchase request submitted successfully!');
        location.reload();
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
