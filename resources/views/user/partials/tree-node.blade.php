<div class="tree-node">
  <img src="{{ asset('assets/img/userImage.png') }}" class="user-icon" alt="User">
  <div class="node-info">
    <h5>{{ $user->name }}</h5>
    <p>ID: {{ $user->user_id }}</p>
  </div>
</div>

@if($user->children->count())
  <div class="tree-line-vertical"></div>
  <div class="tree-horizontal-connector"></div> <!-- Add this line -->
  <div class="children-wrapper">
    @foreach($user->children as $child)
      <div class="tree-child">
        <div class="tree-line-vertical-child"></div>
        @include('user.partials.tree-node', ['user' => $child])
      </div>
    @endforeach
  </div>
@endif
