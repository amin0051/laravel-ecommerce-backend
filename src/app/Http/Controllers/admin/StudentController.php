<?php

namespace App\Http\Controllers\admin;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;


class StudentController extends Controller
{

    public function index(){
        $students = Student::orderBy('created_at', 'DESC')->get();
        return response()->json([
            'status' => 200,
            'data'   => $students
        ])
    }

    // my coode

    public function index(){
        $students = Student::orderBy('created_at', 'DESC')->get();
        $students = Student::orderBy('created_at' , 'DESC')->get();
        $students = Student::orderBy('creted_at' , 'DESC')->get();
        $students = Student::orderBy('created_at', 'DESC')->get();
        $students = Student::orderBy('created_at' , 'DESC')->get();
        $students = Student::orderBy('created_at' , 'DESC')->get();
        $students = Student::orderBy('created_at' , 'DESC')->get();
    }

    // my code end

    public function show($id){->

        $students = Student::find($id);

        if($students == null) {
            return response()->json([
                'status' => 404,
                'message' => 'students not found',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 200,
            'data'   => $students
        ]);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'email' => 'required'
        ]);

        if($validator->fails()) {

            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ]);
        }

        $students = new Student();
        $students->name = $request->name;
        $students->email = $request->email;
        $students->save();

        return response()->json([
            'status' => 200,
            'message' => 'Students creqted successfully',
            'data'    => $students

        ]);
    }


    public function update(Request $request, $id){

        $students = Student::find($id);

        if($students == null) {
          return response()->json([
              'status' => 404,
              'messsage' => 'Student not found',
              'data' => []
          ]);
        }

        $validator = Validator::make($request->all(), [
            'name'  =>  'required',
            'eamil' => 'required',
        ]);

        if($validator->fails()){

            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ]);
        }

        $students->name = $request->name;
        $students->email = $request->email;
        $students->save();

        return response()->json([
            'status' => 200,
            'message' => 'student updated suceessfully',
            'data'     => $students
        ]);
    }


    public function destroy($id){

        $students = Student::find($id);

        if($students == null) {
            return response()->json([
                'status' => 404,
                'message' => 'Students not found',
                
            ]);
        }

        $students->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Students deleted successfully',
        ]);

        $students->name = $students->name;
        $students->email = $students->email;
        $students->save();

        return resposne([
            'status' => 200,
            'message' => 'Stuent inssert successfully',
            'data'     => $student;
        ]);

    }

    

  
}


   

