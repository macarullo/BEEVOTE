<?php

namespace App\Http\Requests;

use App\Models\Vote;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CastVoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only active voters can cast votes
        return auth()->check()
            && auth()->user()->isVoter()
            && auth()->user()->isActive();
    }

    public function rules(): array
    {
        $electionId = $this->route('election')?->id
            ?? $this->route('election');

        return [
            'candidates' => [
                'required',
                'array',
                'min:1',
            ],
            'candidates.*' => [
                'required',
                function ($attribute, $value, $fail) use ($electionId) {
                    $ids = is_array($value) ? $value : [$value];
                    
                    foreach ($ids as $id) {
                        if (!is_numeric($id) && $id !== 'abstain') {
                            $fail("The selected candidate ID is invalid.");
                            return;
                        }

                        if ($id === 'abstain') continue;

                        $exists = \Illuminate\Support\Facades\DB::table('candidates')
                            ->where('id', $id)
                            ->where('election_id', $electionId)
                            ->whereNull('deleted_at')
                            ->exists();

                        if (!$exists) {
                            $fail("The selected candidate is not valid for this election.");
                            return;
                        }
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'candidate_id.required' => 'Please select a candidate before submitting.',
            'candidate_id.exists' => 'The selected candidate is not valid for this election.',
        ];
    }
}