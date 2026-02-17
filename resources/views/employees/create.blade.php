<div>
   @extends('layout')

@section('content')

<form action="{{ route('employees.store') }}" method="POST">
    @csrf

    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="text" name="phone" class="form-control mb-2" placeholder="Phone" required>
    <input type="text" name="department" class="form-control mb-2" placeholder="Department" required>
    <input type="number" name="salary" class="form-control mb-2" placeholder="Salary" required>

    <button type="button" class="btn btn-success" onclick="confirmSave()">Save</button>

</form>

@endsection


<script>
function confirmSave() {
    Swal.fire({
        title: 'Save Employee?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Save'
    }).then((result) => {
        if (result.isConfirmed) {
            document.querySelector('form').submit();
        }
    })
}
</script>

</div>
