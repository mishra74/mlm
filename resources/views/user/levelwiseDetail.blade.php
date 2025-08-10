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
        <a href="#" class="btn btn-label-info btn-round me-2">My Direct</a>
      </div>
    </div>
<!-- main body -->

<div class="card">
                  <div class="card-header">
                    <div class="card-title">My Direct</div>
                  </div>
                  <div class="card-body">
                    
                    <table class="table table-striped mt-3">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">UserId</th>
                          <th scope="col">Name</th>
                          <th scope="col">Sponsor ID</th>
                          <th scope="col">Sponsor Name</th>
                          <th scope="col">Joining Date</th>
                           <th scope="col">Capacity</th>

                          

                        </tr>
                      </thead>
                      <tbody>
                        @php
                        $index=1;
                        @endphp
                      @foreach($users as $item)
<tr>
  <td>{{$index++}}</td>
  <td>{{ $item->user_id }}</td>
  <td>{{ $item->name }}</td>
    <td>{{ $item->responser_id }}</td>
        <td>{{ $myid->name }}</td>


  <td>{{  date('d-m-y', strtotime($item->created_at)) }}</td>
  <td>{{count(App\Models\User::where('responser_id',$item->user_id)->get())}}</td>
  
  

</tr>
@endforeach

                       
                      </tbody>
                    </table>
                   
                   
                   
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
