<?php

namespace App\Http\Controllers;
use App\Models\Officetiming;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OfficetimeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures only logged-in users access the controller
        $this->middleware('permission:create office_time')->only(['create']);
        $this->middleware('permission:view office_time')->only(['view']);
        $this->middleware('permission:edit office_time')->only(['edit', 'update']);
        $this->middleware('permission:delete office_time')->only(['destroy']);
        
    }

    public function create(){ 
        
        return view('officetimings.create');
    }

    public function store(Request $req)
    {
        // Validate input
        $req->validate([
            'entry_time' => 'required|date_format:H:i',
            'exit_time' => 'required|date_format:H:i',
            'break_hours' => 'required|date_format:H:i',
            'working_hours' => 'required|date_format:H:i'
        ]);
    
        // Convert break time to seconds
        $breakTimeParts = explode(':', $req->break_hours);
        $breakInSeconds = ($breakTimeParts[0] * 3600) + ($breakTimeParts[1] * 60);
    
        // Convert working hours to seconds
        $workingTimeParts = explode(':', $req->working_hours);
        $workingInSeconds = ($workingTimeParts[0] * 3600) + ($workingTimeParts[1] * 60);
    
        Log::info('Break Time in Seconds: ' . $breakInSeconds);
        Log::info('Working Time in Seconds: ' . $workingInSeconds);
    $entrytime=Carbon::parse(  $req->entry_time);
    $exittime=Carbon::parse(  $req->exit_time);
      $totalworkinghours=$entrytime->diffInSeconds($exittime);


    $finalworkinghours=$totalworkinghours-$breakInSeconds;
    $finalWorkingHoursFormatted = gmdate('H:i:s', $finalworkinghours);
        // Save to database
        $data = new Officetiming();
        $data->entry_time = $req->entry_time;
        $data->exit_time = $req->exit_time;
        $data->break_hours = $req->break_hours; 
        $data->working_hours = $finalWorkingHoursFormatted; 
        $data->save();
    
        return redirect()->to('officetime/view')->with('success', 'Timings added successfully.');
    }
    

 public function view()
 {
     
     $return = Officetiming::all();
     return view('officetimings.view',compact('return'));
 }


 public function edit($id){ 
    $return= Officetiming::findOrFail($id);
  
    return view('officetimings.edit', compact('return'));
}

public function update(Request $req, $id)
{
   // Convert break time to seconds
   $breakTimeParts = explode(':', $req->break_hours);
   $breakInSeconds = ($breakTimeParts[0] * 3600) + ($breakTimeParts[1] * 60);

   // Convert working hours to seconds
//    $workingTimeParts = explode(':', $req->working_hours);
//    $workingInSeconds = ($workingTimeParts[0] * 3600) + ($workingTimeParts[1] * 60);

//    Log::info('Break Time in Seconds: ' . $breakInSeconds);
//    Log::info('Working Time in Seconds: ' . $workingInSeconds);


$entrytime=Carbon::parse(  $req->entry_time);
$exittime=Carbon::parse(  $req->exit_time);
 $totalworkinghours=$entrytime->diffInSeconds($exittime);

    $entrytime=Carbon::parse(  $req->entry_time);
    $exittime=Carbon::parse(  $req->exit_time);
      $totalworkinghours=$entrytime->diffInSeconds($exittime);


    $finalworkinghours=$totalworkinghours-$breakInSeconds;
    $finalWorkingHoursFormatted = gmdate('H:i:s', $finalworkinghours);
    $data = Officetiming::findOrFail($id);
    $data->entry_time=$req->entry_time;
    $data->exit_time=$req->exit_time;
    $data->break_hours=$req->break_hours;
    $data->working_hours=$finalWorkingHoursFormatted;
    $data->save();

    return redirect()->to('officetime/view')->with('success', 'Officetime is  updated successfully.');
}


public function destroy($id)
{
    $employee = Officetiming::findOrFail($id); 
    $employee->delete(); 
    return redirect()->to('officetime/view')->with('success', 'Timings deleted successfully.');

    $data->save();
}
}
