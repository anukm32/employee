<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();

        // Basic search across name and email
        if ($request->filled('search')) {
            $q = $request->input('search');
            $query->where(function ($sub) use ($q) {
                $sub->where('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        // Advanced filters
        if ($request->filled('department')) {
            $query->where('department', $request->input('department'));
        }

        if ($request->filled('position')) {
            $query->where('position', 'like', '%'.$request->input('position').'%');
        }

        if ($request->filled('min_salary')) {
            $query->where('salary', '>=', (float) $request->input('min_salary'));
        }

        if ($request->filled('max_salary')) {
            $query->where('salary', '<=', (float) $request->input('max_salary'));
        }

        if ($request->filled('hired_from')) {
            $query->whereDate('hired_at', '>=', $request->input('hired_from'));
        }

        if ($request->filled('hired_to')) {
            $query->whereDate('hired_at', '<=', $request->input('hired_to'));
        }

        // Sorting
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if (in_array($sort, ['first_name', 'last_name', 'salary', 'hired_at'])) {
                $dir = $request->input('dir', 'asc') === 'desc' ? 'desc' : 'asc';
                $query->orderBy($sort, $dir);
            }
        } else {
            $query->orderBy('id', 'desc');
        }

        $employees = $query->paginate(10)->withQueryString();

        // If AJAX request, return only the table HTML (for client-side replacement)
        if ($request->ajax()) {
            return view('employees._table', compact('employees'))->render();
        }

        return view('employees.index', compact('employees'));
    }
}
