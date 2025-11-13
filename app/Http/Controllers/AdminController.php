<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function searchall(Request $request)
    {
        $course = $request->query('course');
        $time = $request->query('time');
        $query = DB::table('tb_Classes');
        if (!empty($course)) {
            $query->where('Course', 'like', "%{$course}%");
        }
         if (!empty($time)) {
            $query->where('time', 'like', "%{$time}%");
        }
        $classes = $query->get();
        return response()->json([
            'status' => 200,
            'message' => 'Classes retrieved successfully.',
            'data' => $classes
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function searchclasses(Request $request)
    {
     return response()->json([
            'status' => 200,
            'message' => 'Classes test route retrieved successfully.',
            // 'data' => $classes
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
