@extends('admin.layout.app')
@section('content')

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Dashboards/Users</h3>
        <h6 class="op-7 mb-2"></h6>
      </div>
      
    </div>
<!-- main body -->

<div class="card">
                  <div class="card-header">
                    <div class="card-title">Users</div>
                  </div>
                  <div class="card-body">
                    
                    <table class="table table-striped mt-3">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">User ID</th>
                          <th scope="col">User Name</th>
                          <th scope="col">Email</th>
                          <th scope="col">Responser Name</th>
                          <th scope="col">Action</th>

                        </tr>
                      </thead>
                      <tbody>
                         @php
                        $i=1
                        @endphp
                    @foreach($users as $item)
    @php
        $responser = $users->where('user_id', $item->responser_id)->first();
        $responserName = $responser ? $responser->name : 'N/A';

    @endphp
    @if($item->role!="admin")
    <tr>
        <td>{{$i++}}</td>
        <td>{{ $item->user_id }}</td>
        <td>{{ $item->name }}</td>
        <td>{{ $item->email }}</td>
        <td>{{ $responserName }}</td>
        <td><a href="{{route('admin.userdetail',$item->id)}}"><button class="btn btn-primary">View</button></a></td>
        <td>
            <form action="{{ route('admin.user.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endif
@endforeach

                       
                      </tbody>
                    </table>
                   
                 <div class="d-flex justify-content-center">
{{ $users->links('pagination::bootstrap-5') }}  {{-- for Bootstrap 5 --}}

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
