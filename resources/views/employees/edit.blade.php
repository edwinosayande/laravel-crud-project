<div>
    @extends('layout')

@section('content')

<form action="{{ route('employees.update', $employee->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $employee->name }}" class="form-control mb-2" required>
    <input type="email" name="email" value="{{ $employee->email }}" class="form-control mb-2" required>
    <input type="text" name="phone" value="{{ $employee->phone }}" class="form-control mb-2" required>
    <input type="text" name="department" value="{{ $employee->department }}" class="form-control mb-2" required>
    <input type="number" name="salary" value="{{ $employee->salary }}" class="form-control mb-2" required>

    <button type="button" class="btn btn-primary" onclick="confirmUpdate()">Update</button>

</form>

@endsection

<script>
function confirmUpdate() {
    Swal.fire({
        title: 'Update Employee?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Update'
    }).then((result) => {
        if (result.isConfirmed) {
            document.querySelector('form').submit();
        }
    })
}
</script>


</div>
