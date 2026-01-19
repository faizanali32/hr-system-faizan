<?php

namespace App\Http\Controllers;
use App\Models\BonusType;
use Illuminate\Http\Request;

class BonusTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create bonus_type')->only('create');
        $this->middleware('permission:view bonus_type')->only('view'); 
        $this->middleware('permission:edit bonus_type')->only('edit');
        $this->middleware('permission:delete bonus_type')->only('destroy');
    }

    public function create(){ 
        return view('bonus_type.create');
    }

    public function store(Request $req)
    {
    
       $data= new BonusType();
       $data->bonus_type=$req->bonus_type;
       $data->save();
    
       return redirect()->to('bonus_type/view')->with('success', 'Bonus_type added successfully.');
    
    }

    public function view(){ 
        $return= BonusType::get();
        return view('bonus_type.view', compact('return'));
    }
    
    
    public function edit($id){ 
        $return= BonusType::findOrFail($id);
        return view('bonus_type.edit', compact('return'));
    }

    public function update(Request $req, $id)
    {
        
        $data = BonusType::findOrFail($id);
    
        $data->bonus_type=$req->bonus_type;
        $data->save();
    
       
        return redirect()->to('bonus_type/view')->with('success', 'Bonus_type is updated successfully.');;
    }
    


    public function destroy($id)
    {
        $data = BonusType::findOrFail($id); 
        $data->delete(); 
        return redirect()->to('bonus_type/view')->with('success', 'Bonus_type deleted successfully.');;
    
        $data->save();
    }

}
