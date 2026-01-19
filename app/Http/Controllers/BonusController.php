<?php

namespace App\Http\Controllers;
use App\Models\BonusType;
use App\Models\Bonus;
use App\Models\Salary;
use Illuminate\Http\Request;

class BonusController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:assign_bonus')->only('create');
        $this->middleware('permission:delete_bonus')->only('destroy');
    }

    public function create($salary_id)
    {
        $bonus_types = BonusType::all(); 
        $bonuses = Bonus::where('salary_id', $salary_id)->get(); 
        return view('bonus.create', compact('bonus_types','salary_id','bonuses'));
    }

    public function store(Request $req) {
        $req->validate([
        
            'bonus_type_id' => 'required',
            'bonus' => 'required',
            'reason' => 'required',
      
        ]);

             
             $data = new Bonus();
            $data->salary_id = $req->salary_id;
             $data->bonus_type_id = $req->bonus_type_id;
             $data->bonus = $req->bonus;
             $data->reason = $req->reason;
       
             $data->save();
         
             return redirect()->to('salary/view')->with('success', 'Bonus added  successfully.');
              

}


public function destroy($id)
{
    
    $data = Bonus::findOrFail($id); 
    $data->delete(); 

    return redirect()->to('salary/view')->with('success', 'Bonus deleted successfully.');
}

}
