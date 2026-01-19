<?php

namespace App\Http\Controllers;

use App\Models\DeductionType;
use Illuminate\Http\Request;

class DeductionTypeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create deduction_type')->only('create');
        $this->middleware('permission:view deduction_type')->only('view'); 
        $this->middleware('permission:edit deduction_type')->only('edit');
        $this->middleware('permission:delete deduction_type')->only('destroy');
    }
    public function create(){ 
        return view('deduction_type.create');
    }

    public function store(Request $req)
    {
    
       $data= new DeductionType();
       $data->deduction_type=$req->deduction_type;
       $data->save();
    
       return redirect()->to('deduction_type/view')->with('success', 'Deduction_type added successfully.');
    
    }

    public function view(){ 
        $return= DeductionType::get();
        return view('deduction_type.view', compact('return'));
    }
    
    
    public function edit($id){ 
        $return= DeductionType::findOrFail($id);
        return view('deduction_type.edit', compact('return'));
    }

    public function update(Request $req, $id)
    {
        
        $data = DeductionType::findOrFail($id);
    
        $data->deduction_type=$req->deduction_type;
        $data->save();
    
       
        return redirect()->to('deduction_type/view')->with('success', 'Deduction_type is updated successfully.');;
    }
    


    public function destroy($id)
    {
        $data = DeductionType::findOrFail($id); 
        $data->delete(); 
        return redirect()->to('deduction_type/view')->with('success', 'Deduction_type deleted successfully.');;
    
        $data->save();
    }
}
