<?php

namespace App\Http\Controllers;


use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::paginate(5);
        return view('home', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:25|min:5',
            'age' => 'required|integer|min:20',
            'address' => 'required|string|max:40|min:10',
            'phone_number' => 'required|integer|min:9|max:12|regex:/^08[0-9]{7,10}$/',
        ],
        [
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name cannot exceed 25 characters.',
            'name.min' => 'Name must be at least 5 characters.',
            'age.required' => 'Age is required.',
            'age.integer' => 'Age must be an integer.',
            'age.min' => 'Age must be at least 20.',
            'address.required' => 'Address is required.',
            'address.string' => 'Address must be a string.',
            'address.max' => 'Address cannot exceed 40 characters.',
            'address.min' => 'Address must be at least 10 characters.',
            'phone_number.required' => 'Phone number is required.',
            'phone_number.integer' => 'Phone number must be an integer.',
            'phone_number.min' => 'Phone number must be at least 9 digits.',
            'phone_number.max' => 'Phone number cannot exceed 12 digits.',
            'phone_number.regex' => 'Phone number must start with "08" and contain only digits.'
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:25|min:5',
            'age' => 'required|integer|min:20',
            'address' => 'required|string|max:40|min:10',
            'phone_number' => 'required|min:9|max:12|regex:/^08[0-9]{7,10}$/',
        ],
        [
            'name.required' => 'Name is required.',
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name cannot exceed 25 characters.',
            'name.min' => 'Name must be at least 5 characters.',
            'age.required' => 'Age is required.',
            'age.integer' => 'Age must be an integer.',
            'age.min' => 'Age must be at least 20.',
            'address.required' => 'Address is required.',
            'address.string' => 'Address must be a string.',
            'address.max' => 'Address cannot exceed 40 characters.',
            'address.min' => 'Address must be at least 10 characters.',
            'phone_number.required' => 'Phone number is required.',
            'phone_number.min' => 'Phone number must be at least 9 digits.',
            'phone_number.max' => 'Phone number cannot exceed 12 digits.',
            'phone_number.regex' => 'Phone number must start with "08" and contain only digits.'
        ]);

        $employee->update($request->all());
        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
