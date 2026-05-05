<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamAttemptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'attempt_id'   => $this->id,
            'student'      => [
                'id'   => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'correct'      => $this->correct ?? 0,
            'incorrect'    => $this->incorrect ?? 0,
            'skipped'      => $this->skip ?? 0,
            'score'        => $this->score ?? 0,
            'submitted_at' => $this->end_time,
        ];
    }
}
