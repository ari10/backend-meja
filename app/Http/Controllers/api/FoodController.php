<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        return response()->json(Food::all());
    }

    public function store(Request $request)
    {
        $food = Food::create($request->all());
        return response()->json($food);
    }

    public function update(Request $request, $id)
    {
        $food = Food::findOrFail($id);
        $food->update($request->all());

        return response()->json($food);
    }

    public function destroy($id)
    {
        Food::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
