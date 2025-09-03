<?php

namespace App\Http\Controllers;

use App\Http\Requests\ToDoRequest;
use App\Models\ToDo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

class ToDoController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;


    public function index(): JsonResponse
    {
        $todos = ToDo::all();
        return response()->json($todos);
    }
    public function store(ToDoRequest $request): JsonResponse
    {
        $todo = ToDo::create($request->validated());
        return response()->json($todo, 201);
    }

    public function show(ToDo $todo): JsonResponse
    {
        return response()->json($todo);
    }

    public function update(ToDoRequest $request, ToDo $todo): JsonResponse
    {
        $todo->update($request->validated());
        return response()->json($todo);
    }

    public function destroy(ToDo $todo): JsonResponse
    {
        $todo->delete();
        return response()->json(['message' => 'Deleted']);
    }

}
