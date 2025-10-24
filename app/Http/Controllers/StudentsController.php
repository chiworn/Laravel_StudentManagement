<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentsController extends Controller
{
    public function getclass()
    {
        $classes = DB::table('tb_Classes')->get();
        return response()->json([
            'message' => 'success',
            'data'    => $classes
        ], 200);
    }
public function insert(Request $request)
{
    $validated = $request->validate([
        'Course'  => 'required|string|max:100',
        'time'    => 'required|string|max:50',
        'term'    => 'required|string|max:50',
        'teachid' => 'required|integer',
        'room'    => 'required|string|max:50',
    ]);

    $id = DB::table('tb_Classes')->insertGetId([
        'Course'     => $validated['Course'],
        'time'       => $validated['time'],
        'term'       => $validated['term'],
        'teachid'    => $validated['teachid'],
        'room'       => $validated['room'],
        'Create_at' => now(),
        'update_at' => now(),
    ]);

    $class = DB::table('tb_Classes')->where('id', $id)->first();

    return response()->json([
        'message' => 'Insert success',
        'class'   => $class
    ], 201);
}

    public function show(string $id)
    {
           $classes = DB::table('tb_Classes')->where('teachid',$id)->get();
            if (!$classes) {
            return response()->json([
                'message' => 'Class not found'
            ], 404);
            }

        return response()->json([
            'message' => 'Success',
            'data' => $classes
        ], 200);
        }
 public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'Course'   => 'required|string|max:100',
        'time'     => 'required|string|max:50',
        'term'     => 'required|string|max:50',
        'teachid'  => 'required|integer',
        'room'     => 'nullable|string|max:50',
    ]);

    $class = DB::table('tb_Classes')->where('id', $id)->first();
    if (!$class) {
        return response()->json([
            'message' => 'Class not found'
        ], 404);
    }

    // Update record
    DB::table('tb_Classes')->where('id', $id)->update([
        'Course'    => $validated['Course'],
        'time'      => $validated['time'],
        'term'      => $validated['term'],
        'teachid'   => $validated['teachid'],
        'room'      => $validated['room'] ?? $class->room,
        'update_at' => now(),
    ]);

    // Fetch the updated class
    $updatedClass = DB::table('tb_Classes')->where('id', $id)->first();

    return response()->json([
        'message' => 'Update success',
        'class'   => $updatedClass
    ], 200);
}

    public function destroy(string $id)
    {
        $class = DB::table('tb_Classes')->where('id', $id)->first();
            if (!$class) {
                return response()->json([
                    'message' => 'Class not found'
                ], 404);
            }
          DB::table('tb_Classes')->where('id', $id)->delete();
          return response()->json([
            'message' => 'Delete success'
          ], 200);
    }

    public function getstu(){
        $allstu = DB::table('tb_students')->get();
        return response()->json(['message'=>'Get data Success','Data'=> $allstu]);
    }
      public function insertstu(Request $req){
         $validated = $req->validate([
        'name'    => 'required|string|max:100',
        'gender'  => 'required|in:Male,Female',   
        'phone'   => 'required|string|max:20',    
        'classid' => 'required|integer', 
    ]);
    DB::table('tb_students')->insert([
        'name'      => $validated['name'],
        'gender'    => $validated['gender'],
        'phone'     => $validated['phone'],
        'classid'   => $validated['classid'],
        'create_at' => now(),
        'update_at' => now(),
    ]);
         return response()->json(['message' => 'Insert success'], 201);
    }

     public function showstu(string $id){
        $student = DB::table('tb_students')->where('classid', $id)->get();
        if (!$student) {
            return response()->json([
                'message' => 'Student not found'
            ], 404);
        }
        return response()->json([
            'message' => 'Success',
            'datas' => $student
        ], 200);     
    }

       public function updatestu(Request $req , $id){
       $student = DB::table('tb_students')->where('id', $id)->first();
        if (!$student) {
        return response()->json(['message' => 'Student not found'], 404);
    }
    $validated = $req->validate([
        'name'    => 'sometimes|required|string|max:100',
        'gender'  => 'sometimes|required|in:Male,Female',
        'phone'   => 'sometimes|required|string|max:20',
        'classid' => 'sometimes|required',
    ]);


    DB::table('tb_students')->where('id', $id)->update(array_merge(
        $validated,
        ['update_at' => now()]
    ));

    $updatedStudent = DB::table('tb_students')->where('id', $id)->first();

    return response()->json([
        'message' => 'Student updated',
        'data'    => $updatedStudent
    ], 200);
    }
      public function destroystu(Request $req , string $id){
        $delete = DB::table('tb_students')->where('id',$id)->delete();
        if(!$delete){
             return response()->json(['message' => 'Student not found'], 404);
        }
             return response()->json(['message'=>'Delete Success'],200);
    }
          
}
