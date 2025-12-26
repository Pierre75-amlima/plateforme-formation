@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Succès !',
        text: "{{ session('success') }}",
        toast: true,
        position: "{{ session('toast_position', 'top-end') }}",
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Erreur !',
        text: "{{ session('error') }}",
        toast: true,
        position: "{{ session('toast_position', 'top-end') }}",
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif