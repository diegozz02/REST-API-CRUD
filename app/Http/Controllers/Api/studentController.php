<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class studentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        $data=[
            'students'=>$students,
            'status'=>200
        ];
        return response()->json($data, 200);
    }
    public function store (Request $request){
        $validator = Validator::make($request->all(),[
            'name'=> 'required|max:255',
            'email'=>'required|email|unique:student',
            'phone'=>'required|digits:10',
            'language'=>'required|in:English,Spanish,French'
        ]);
        if ($validator->fails()){
            $data=[
                'message'=>'Error in validation data',
                'errors'=>$validator->errors(),
                'status'=>400
            ];
            return response()->json($data, 400);
        }
        $students = Student::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'language'=>$request->language
        ]); 
        if(!$students){
            $data =[
                'message'=>'error at creating student',
                'status'=>500
            ];
            return response()->json($data, 500);
        }
        $data = [
            'student'=>$students,
            'status'=>201
        ];
        return response()->json($data, 201);
    }
    public function show($id){
        $student = Student::find($id);

        if(!$student){
            $data = [
                'message'=> 'Student not found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }
        $data=[
            'student'=>$student,
            'status'=>200
        ];
        return response()->json($data, 200);
    }
    public function destroy($id){
        $student = Student::find($id);
        if(!$student){
            $data = [
                'message'=>'Student not found',
                'status'=>404
            ];
            return response()->json($data, 404);
        }
        $student->delete();
        $data =[
            'message'=>'Student deleted',
            'status'=>200
        ];
        return response()->json($data, 200);
    }
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            $data = [
                'message' => 'Student not found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:student',
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish,French'
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error in validating data',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->language = $request->language;

        $student->save();

        $data = [
            'message' => 'Student updated',
            'student' => $student,
            'status' => 200
        ];

        return response()->json($data, 200);
    }
}
