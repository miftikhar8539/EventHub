<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $event ? $this->user()->can('update', $event) : $this->user()->can('create', Event::class);
    }

    public function rules(): array
    {
        $event = $this->route('event');
        $sold = $event?->ticketsSold() ?? 0;

        return [
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            // An event that is already running can still be edited, a new one starts later.
            'start_date' => ['required', 'date', ...($event ? [] : ['after:now'])],
            'end_date' => ['required', 'date', 'after:start_date'],
            'location' => ['required', 'string', 'min:3', 'max:160'],
            'category' => ['nullable', Rule::in(config('eventhub.categories'))],
            'capacity' => ['required', 'integer', 'min:'.max(1, $sold), 'max:100000'],
            // 10 tickets at the highest price still fit the amount column.
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'status' => ['required', Rule::in($this->user()->isDemo() ? ['Draft'] : ['Draft', 'Confirmed', 'Cancelled'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        $sold = $this->route('event')?->ticketsSold() ?? 0;

        return [
            'start_date.after' => 'Choose a start time in the future.',
            'end_date.after' => 'The end must be later than the start.',
            'capacity.min' => $sold > 0
                ? "{$sold} tickets are already booked, so capacity cannot go below {$sold}."
                : 'Capacity must be at least 1.',
            'status.in' => $this->user()->isDemo() ? 'On the demo site new events stay drafts. Choose Draft.' : 'Choose Draft, Confirmed or Cancelled.',
            'image.max' => 'The image is larger than 2 MB. Choose a smaller one.',
        ];
    }
}
