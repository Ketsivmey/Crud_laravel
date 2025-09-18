<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
   public function showEmployee(){
    $employees = Employee::paginate(5);  // cleaner than query()->get()

   return view('dashboad', compact('employees'));
   }
  public function addEmployee(Request $request){
    $input = $request->validate([
        'name'      => 'required',
        'gender'    => 'required',
        'address'   => 'required',
        'position'  => 'required',
        'salary'    => 'required',
        'telephone' => 'required',
        'hire_date' => 'required|date'
    ]);

    // Remove $ and commas from salary
    $input['salary'] = floatval(str_replace(['$', ','], '', $input['salary']));

    // Insert employee
    $insert = Employee::create($input);

    if($insert){
        return redirect('/')->with('success','Add Employee Success');
    } else {
        return redirect('/')->with('error', 'Failed to add employee');
    }
}

public function DeleteEmployee(Request $request)
{
    $id = $request->input('em_id');   // ចាប់ id ពី hidden input
    $employee = Employee::find($id);

    if ($employee) {
        $name = $employee->name;   // ចាប់ឈ្មោះ
        $employee->delete();
        return redirect()->back()->with('success', "Employee {$name} deleted successfully!");
    } else {
        return redirect()->back()->with('error', 'Employee not found!');
    }
}

   public function updateEmployee(Request $request){
    $request->validate([
       'name'      => 'required',
        'gender'    => 'required',
        'address'   => 'required',
        'position'  => 'required',
        'salary'    => 'required',
        'telephone' => 'required',
        'hire_date' => 'required|date'
    ]);
    $employee = Employee::findOrFail($request->hi_id);

    $employee->update([
        'name'=>$request->name,
        'gender'=>$request->gender,
        'address'=>$request->address,
        'position'=>$request->position,
        'salary'=>floatval(str_replace(['$',','],'',$request->salary)),
        'telephone'=>$request->telephone,
        'hire_date'=>$request->hire_date,
    ]);

    return redirect()->back()->with('success','Employee updated successfully!');
}
public function search_employee(Request $request){
    $emp_search   = $request->search;
    $emp_position = $request->position;
    $emp_status   = $request->Status;

    // query default
    $query = Employee::query()->orderBy('id','ASC');

    if ($emp_search != '') {
        $query->where('name','LIKE','%'.$emp_search.'%');
    }

    if ($emp_position != 'All Position') {
        $query->where('position',$emp_position);
    }

    if ($emp_status != 'Status') {
        $query->where('status',$emp_status);
    }

    $employees = $query->paginate(5);

    return view('dashboad', compact('employees'));
}



}
