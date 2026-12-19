<?php

declare(strict_types=1);

namespace Pouya1364\DePlzLaravel;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Lang;
use Pouya1364\DePlz\GermanState;
use Pouya1364\DePlz\PLZ;

final readonly class GermanPlz implements ValidationRule
{
    /** @param GermanState|null $state only accept PLZs in this federal state */
    public function __construct(private ?GermanState $state = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Integers are rejected because they cannot hold a leading zero.
        if (! is_string($value) || ! PLZ::isValid($value)) {
            $fail('de-plz::validation.plz')->translate();

            return;
        }

        if ($this->state !== null && PLZ::getState($value) !== $this->state) {
            $fail('de-plz::validation.plz_state')->translate([
                'state' => Lang::get("de-plz::validation.states.{$this->state->value}"),
            ]);
        }
    }
}
