<?php

namespace App\Http\Requests;

use App\Models\Room;
use Illuminate\Validation\Rule;

class RoomMealPlanRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $room = $this->route('room');
        if ($room instanceof Room) {
            $this->merge(['room_id' => $room->getKey()]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roomId = $this->input('room_id') ?? $this->routeValue('room_meal_plan', 'room_id');

        return [
            'room_id' => [...$this->requiredForCreate(), 'integer', 'exists:rooms,id'],
            'name' => [
                ...$this->requiredForCreate(),
                'string',
                'max:150',
                Rule::unique('room_meal_plans', 'name')->where('room_id', $roomId)->ignore($this->routeValue('mealPlan') ?? $this->routeValue('room_meal_plan')),
            ],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
