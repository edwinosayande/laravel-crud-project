<div>
    @extends('layout')

@section('content')

<a href="{{ route('employees.create') }}" class="btn btn-primary mb-3">Add Employee</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Department</th>
            <th>Salary</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($employees as $employee)
        <tr>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->email }}</td>
            <td>{{ $employee->phone }}</td>
            <td>{{ $employee->department }}</td>
            <td>{{ $employee->salary }}</td>
            <td>
                <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">Edit</a>

        <form id="delete-form-{{ $employee->id }}" 
            action="{{ route('employees.destroy', $employee->id) }}" 
        method="POST" 
      style="display:inline;">
    @csrf
    @method('DELETE')

    <button type="button" class="btn btn-danger btn-sm"
        onclick="confirmDelete({{ $employee->id }})">
        Delete
    </button>
</form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection


<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This employee will be deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    })
}
</script>
