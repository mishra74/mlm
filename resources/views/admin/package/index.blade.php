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
        <a href="{{route('admin.add.package')}}" class="btn btn-label-info btn-round me-2">Add Package</a>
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
                          <th scope="col">Rate(%)</th>
                          <th scope="col">Validity</th>
                          <th scope="col">Cost</th>
                          <th scope="col">Action</th>

                        </tr>
                      </thead>
                      <tbody>
                        @php
                        $i=1
                        @endphp
                      @foreach($package as $item)
<tr>
  <td>{{$i++}} </td>
  <td>{{ $item->Package_name }}</td>
  <td>{{ $item->rate }}%</td>
  <td>{{ $item->validity }} Months</td>
  <td>&#8377;{{ $item->cost }}</td>
          <td><a href="{{route('admin.edit.package',$item->id)}}"><button class="btn btn-primary">Edit</button></a></td>
  <td>
  <form action="{{ route('admin.delete.package', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Delete</button>
  </form>
</td>


</tr>
@endforeach

                       
                      </tbody>
                    </table>
                   
                  <div class="d-flex justify-content-center">
{{ $package->links('pagination::bootstrap-5') }}  {{-- for Bootstrap 5 --}}

  </div> 
                   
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
