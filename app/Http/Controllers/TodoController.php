<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Dotenv\Validator;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;
use Symfony\Contracts\Service\Attribute\Required;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response(["data" => [1,2,3]], 200)->header("Content-type", "application/json");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                "title" => "Required",
                "created_by" => "Required",
                "imageFile" => "Required|mimes:png,jpg,jpeg",
            ]);

            if ($validator->fails) {
                Todo::create([
                    "title" => $request->title,
                    "created_by" => $request->created_by,
                    "description" => $request->description,
                    "imageFile" => $request->imageFile,
                ]);
            }else {
                return response(["data" => $validator->errors()], 400)->header("Content-type", "application/json");
            }
        } catch (\Throwable $th) {
            //throw $th;
            return response(["data" => $th], 500)->header("Content-type", "application/json");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        //
    }
}
