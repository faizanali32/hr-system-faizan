<?php

namespace App\Http\Controllers;
use App\Models\Relation;
use Illuminate\Http\Request;

class RelationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create relation')->only('create');
        $this->middleware('permission:view relation')->only('view');
        $this->middleware('permission:edit relation')->only(['edit', 'update']);
        $this->middleware('permission:delete relation')->only('destroy');
    }

    public function create(){ 
        return view('relation.create');
    }
    
    public function store(Request $req)
    {
       
    
       $data= new Relation();
       $data->relation=$req->relation;
       $data->save();
    
       return redirect()->to('relation/view')->with('success', 'Relation is added  successfully.');
    
    }

    public function view(){ 
        $return= Relation::get()->sortBy('relation');
        return view('relation.view', compact('return'));
    }

    public function edit($id){ 
        $return= Relation::findOrFail($id);
        return view('relation.edit', compact('return'));
    }


    public function update(Request $req, $id)
{
    
    $data = Relation::findOrFail($id);

    $data->relation=$req->relation;
    $data->save();

    return redirect()->to('relation/view')->with('success', 'Relation is updated successfully.');
}


public function destroy($id)
{
    $employee = Relation::findOrFail($id); // Find the employee by ID
    $employee->delete(); // Delete the employee record
    return redirect()->to('relation/view')->with('success', 'Relation is deleted successfully.');

    $data->save();
}
}
