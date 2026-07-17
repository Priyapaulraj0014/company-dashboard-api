<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Employee::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->latest()->paginate($request->get('per_page', 12));

        return response()->json([
            'data' => EmployeeResource::collection($employees),
            'meta' => [
                'total'        => $employees->total(),
                'per_page'     => $employees->perPage(),
                'current_page' => $employees->currentPage(),
                'last_page'    => $employees->lastPage(),
            ],
        ]);
    }

    public function store(EmployeeRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['employee_code'] = 'EMP' . str_pad(
            Employee::withTrashed()->count() + 1,
            4, '0', STR_PAD_LEFT
        );

        $employee = Employee::create($data);

        return response()->json(new EmployeeResource($employee), 201);
    }

    public function show(int $id): JsonResponse
    {
        $employee = Employee::findOrFail($id);
        return response()->json(new EmployeeResource($employee));
    }

    public function update(EmployeeRequest $request, int $id): JsonResponse
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->validated());
        return response()->json(new EmployeeResource($employee));
    }

    public function destroy(int $id): JsonResponse
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        return response()->json(['message' => 'Employee deleted successfully']);
    }
}