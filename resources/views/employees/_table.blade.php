<div class="table-responsive">
    <table class="table table-striped">
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Position</th>
            <th class="text-end">Salary</th>
            <th>Hired At</th>
        </tr>
        </thead>
        <tbody>
        @forelse($employees as $emp)
            <tr>
                <td>{{ $emp->first_name }} {{ $emp->last_name }}</td>
                <td>{{ $emp->email }}</td>
                <td>{{ $emp->department }}</td>
                <td>{{ $emp->position }}</td>
                <td class="text-end">{{ number_format($emp->salary, 2) }}</td>
                <td>{{ optional($emp->hired_at)->format('Y-m-d') }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No employees found.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="mt-2">
        {{ $employees->links() }}
    </div>
</div>
