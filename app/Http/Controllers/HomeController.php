<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;




class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }



    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     * 
     */



     public function dashboards(){
        return view('dashboard.dashboard');
    }
 
    /*
    
    public function home(){
        return view('app');
    }
 
    public function practice(){
        return view('practice');
    }

    public function form(){
        return view('form');
    }

    public function savedata(Request $req)
    {
       $data= new Form();
       $data->firstnames=$req->name;
       $data->email=$req->email;
       $data->save();
       return view('form');

 
    }

    public function students(){
        return view('student');
    }
    
    public function student(Request $std)
    {
      
        $data= new Student();
        $data->studentname=$std->stdname;
        $data->studentemail=$std->stdemail;
        $data->save();
        return view('student');
 
    }
    public function exams(){
        return view('exams');
    }

    public function exam(Request $exm)
    {
      
        $data= new Exam();
        $data->examoone=$exm->examone;
        $data->examtw0=$exm->examtwo;
        $data->save();
        return view('exams');
 
    }


    public function employees(){
        return view('employee.create');
    }

    public function employee(Request $emp)
    {
        
        $data= new Employee();
        $data->email=$emp->email;
        $data->readonly=$emp->readonly;
        $data->employeename=$emp->employeename;
        $data->dataexample=$emp->example;
        $data->save();
        return view('employee.create');
 
    }

    */

    public function dashboar(){
        return view('dashboard.dashboard');
    }

}

