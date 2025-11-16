<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function store(Request $request)
    {

        /*Movie::create([
            'name'=>$request->name
        ]);*/
        $Movie= Movie::create($request->all());
        return response()->json([
            'message' =>'create movie has been sucessfully.',
            'data'=>$Movie
        ]);
    }

    public function show()
    {
        $movies = Movie::all();
        /*dd($movie);*/
        return response()->json([
            'message' => 'Movie has been fetch',
            'data'=>$movies
        ]);
    }
}
