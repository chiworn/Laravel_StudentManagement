<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendentController extends Controller
{

    public function index()
    {
     return DB::table('tb_attendances')
            ->join('tb_students', 'tb_attendances.studentID', '=', 'tb_students.id')
            ->select('tb_attendances.*', 'tb_students.name', 'tb_students.classid')
            ->get();
    }

public function store(Request $request)
{
    $request->validate([
        'attendances' => 'required|array',
    ]);

    $insertedData = []; // To store the inserted rows

    foreach ($request->attendances as $item) {
        $data = [
            'studentID' => $item['student_id'],
            'status' => $item['status'],
            'resson' => $item['resson']??null,
            'date' => date('Y-m-d'),
            'create_at' => now(),
            'update_at' => now(),
        ];

        // Insert into database
        DB::table('tb_attendances')->insert($data);

        // Save data for response
        $insertedData[] = $data;
    }

    return response()->json([
        'message' => 'Attendances added successfully',
        'data' => $insertedData
    ]);
}

    /**
     * Display the specified resource.
     */
    public function show(string $stuid)
    {
        $data = DB::table('tb_attendances')
                ->join('tb_students','tb_attendances.studentID','=','tb_students.id')
                ->where('tb_students.id',$stuid)
                ->select(
                    'tb_attendances.attenID',
                    'tb_attendances.status',
                    'tb_attendances.date',
                    'tb_attendances.resson',
                    'tb_students.name',
                    'tb_students.gender',
                    'tb_students.phone',
                    'tb_students.classid',
                    'tb_attendances.create_at',
                    'tb_attendances.update_at'
                )->get();
                if ($data->isEmpty()) {
                    return response()->json(['data' => 'no data for this id']);
                }
                return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status'=>'required|string|max:50',
            'resson'=>$request->status === 'late' ? 'required|string|max:50' : 'nullable|string|max:50'
        ]);
        $update = DB::table('tb_attendances')->where('attenID',$id)->update([
             'status'    => $request->status,
             'resson'    => $request->resson,
             'update_at' => now()   
        ]);
        if(!$update){
             return response()->json([
        'status'  => 404,
        'message' => 'Attendance not found or not updated!',
             ]);
        }
           return response()->json([
            'status'  => 200,
            'message' => 'Attendance updated successfully!',
            'datas' => $update,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
