<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResultResource;
use App\Models\Exam;
use App\Services\StudentResultService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Throwable;

class StudentResultController extends Controller
{
    public function __construct(private StudentResultService $service) {}

    public function show(Exam $exam, int $attempt): StudentResultResource|JsonResponse
    {
        try {
            ['attempt' => $result] = $this->service->getResult($exam, $attempt);

            return new StudentResultResource($result);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
}
