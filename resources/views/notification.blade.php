<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('message'))

<script>
  Swal.fire({
  title: "Alert",
  text: "{{ session('message') }}",
  icon: "Success"
});
</script>
@endif