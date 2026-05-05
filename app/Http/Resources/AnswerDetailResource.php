<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnswerDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $question = $this->questionBank;

        return [
            'question_id'      => $this->question_id,
            'question'         => $question?->title,
            'options'          => $question?->options ?? [],
            'correct_answers'  => $question?->correct_answers ?? [],
            'answer_submitted' => $this->answer_submitted,
            'answer_status'    => $this->answer_status,
            'status_label'     => match ((int) $this->answer_status) {
                1       => 'correct',
                2       => 'incorrect',
                3       => 'skipped',
                default => 'unanswered',
            },
            'is_correct'       => (int) $this->answer_status === 1,
        ];
    }
}
