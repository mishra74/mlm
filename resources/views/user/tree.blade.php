@extends('user.layout.app')
<style>
  .tree-container {
  text-align: center;
  margin: 40px auto;
  position: relative;
}

.parent-node {
  display: flex;
  justify-content: center;
}

.tree-node {
  display: inline-block;
  padding: 10px;
  background: #f9f9f9;
  border-radius: 10px;
  border: 1px solid #ddd;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  position: relative;
  width: 120px;
}

.user-icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  margin-bottom: 10px;
}

.node-info h4, .node-info h5 {
  margin: 0;
  font-size: 16px;
}

.node-info p {
  font-size: 12px;
  color: #555;
  margin: 4px 0 0 0;
}

/* Vertical Line from parent to children */
.tree-line-vertical {
  height: 30px;
  width: 2px;
  background: #555;
  margin: 0 auto;
}

/* Horizontal wrapper for children */
.children-wrapper {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  margin-top: 10px;
  position: relative;
}

/* Each child with its own connector */
.tree-child {
  position: relative;
  padding: 0 20px;
}

.tree-line-horizontal {
  height: 20px;
  width: 2px;
  background:black;
  position: absolute;
  top: -20px;
  left: 50%;
  transform: translateX(-50%);
}
.tree-horizontal {
  height: 2px;
  background: black;
  position: absolute;
  top: 0px;
  left: 50%;
  transform: translateX(-50%);
}
.tree-horizontal-connector {
  height: 2px;
  background: #555;
  width: 80%;
  margin: 0 auto;
  position: relative;
  top: -10px;
  z-index: 1;
}
.tree-line-vertical-child {
  height: 20px;
  width: 2px;
  background: #555;
  margin: 0 auto;
  position: relative;
  top: -20px;
}
</style>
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
<div class="tree-container">
  <!-- Parent Node -->
  <!-- Parent Node -->
<div class="tree-container">
  <div class="parent-node">
    <div class="tree-node" style="background:greenyellow">
      <img src="{{ asset('assets/img/userImage.png') }}" class="user-icon" alt="User">
      <div class="node-info">
        <h4>{{ $myid->name }}</h4>
        <p>ID: {{ $myid->user_id }}</p>
      </div>
    </div>
  </div>

  @if($tree->count())
    <div class="tree-line-vertical"></div>
    <div class="tree-horizontal-connector"></div> <!-- Add this line -->
    <div class="children-wrapper">
      @foreach($tree as $child)
        <div class="tree-child">
          <div class="tree-line-vertical-child"></div>
          @include('user.partials.tree-node', ['user' => $child])
        </div>
      @endforeach
    </div>
  @endif
</div>

</div>


@stop
