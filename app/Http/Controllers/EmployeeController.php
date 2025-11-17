<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // show listing view (page with DataTable)
    public function index()
    {
        $companies = Company::orderBy('name')->get();
        return view('employees.index', compact('companies'));
    }

    // AJAX endpoint returning JSON for DataTables
    public function getData(Request $request)
    {
        $query = Employee::with(['company','manager'])->orderBy('id','desc');

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        $employees = $query->get();

        // transform to simple structure DataTables expects
        $data = $employees->map(function($e){
            return [
                'id' => $e->id,
                'name' => $e->name,
                'email' => $e->email,
                'position' => $e->position,
                'company' => $e->company ? $e->company->name : '',
                'manager' => $e->manager ? $e->manager->name : '',
                'country' => $e->country,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $employees = Employee::orderBy('name')->get(); // for manager select
        return view('employees.create', compact('companies','employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'position' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'manager_id' => 'nullable|exists:employees,id',
            'country' => 'nullable|string|max:255',
        ]);

        Employee::create($request->only(['name','email','position','company_id','manager_id','country']));

        return redirect()->route('employees.index')->with('success','Employee created.');
    }

    public function edit(Employee $employee)
    {
        $companies = Company::orderBy('name')->get();
        $employees = Employee::where('id','!=',$employee->id)->orderBy('name')->get();
        return view('employees.edit', compact('employee','companies','employees'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,'.$employee->id,
            'position' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'manager_id' => 'nullable|exists:employees,id',
            'country' => 'nullable|string|max:255',
        ]);

        $employee->update($request->only(['name','email','position','company_id','manager_id','country']));

        return redirect()->route('employees.index')->with('success','Employee updated.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        // If AJAX request (delete button uses AJAX) return JSON
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success'=>true]);
        }

        return redirect()->route('employees.index')->with('success','Employee deleted.');
    }
}


