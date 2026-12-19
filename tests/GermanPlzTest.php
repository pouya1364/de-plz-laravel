<?php

declare(strict_types=1);

namespace Pouya1364\DePlzLaravel\Tests;

use Illuminate\Support\Facades\Validator;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Pouya1364\DePlz\GermanState;
use Pouya1364\DePlzLaravel\DePlzServiceProvider;
use Pouya1364\DePlzLaravel\GermanPlz;

final class GermanPlzTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [DePlzServiceProvider::class];
    }

    public function test_accepts_a_valid_plz(): void
    {
        self::assertNull($this->error('01067', new GermanPlz));
    }

    public function test_leaves_empty_strings_to_the_required_rule(): void
    {
        self::assertNull($this->error('', new GermanPlz));
    }

    #[DataProvider('invalidValues')]
    public function test_rejects_an_invalid_plz(mixed $value): void
    {
        $message = 'The plz field must be a valid German postal code.';

        self::assertSame($message, $this->error($value, new GermanPlz));
        self::assertSame($message, $this->error($value, new GermanPlz(state: GermanState::BE)));
    }

    /** @return iterable<string, array{mixed}> */
    public static function invalidValues(): iterable
    {
        yield 'too short' => ['1011'];
        yield 'trailing newline' => ["10115\n"];
        yield 'outside the assigned range' => ['00999'];
        yield 'integer' => [10115];
        yield 'array' => [['10115']];
        yield 'boolean' => [true];
    }

    public function test_accepts_a_plz_in_the_required_state(): void
    {
        self::assertNull($this->error('10115', new GermanPlz(state: GermanState::BE)));
    }

    public function test_rejects_a_plz_in_another_state(): void
    {
        self::assertSame(
            'The plz field must be a postal code in the German state of Bavaria.',
            $this->error('10115', new GermanPlz(state: GermanState::BY)),
        );
    }

    public function test_rejects_an_unassigned_plz_only_when_a_state_is_required(): void
    {
        self::assertNull($this->error('05123', new GermanPlz));
        self::assertNotNull($this->error('05123', new GermanPlz(state: GermanState::SN)));
    }

    public function test_messages_are_translated_to_german(): void
    {
        $this->app?->setLocale('de');

        self::assertSame('plz muss eine gültige deutsche Postleitzahl sein.', $this->error('1011', new GermanPlz));
        self::assertSame(
            'plz muss eine Postleitzahl im Bundesland Bayern sein.',
            $this->error('10115', new GermanPlz(state: GermanState::BY)),
        );
    }

    public function test_messages_use_custom_attribute_names(): void
    {
        $validator = Validator::make(['plz' => '1011'], ['plz' => new GermanPlz], attributes: ['plz' => 'postcode']);

        self::assertSame('The postcode field must be a valid German postal code.', $validator->errors()->first('plz'));
    }

    #[DataProvider('locales')]
    public function test_every_state_has_a_name(string $locale): void
    {
        /** @var array{states: array<string, string>} $lines */
        $lines = require __DIR__."/../lang/$locale/validation.php";

        self::assertEqualsCanonicalizing(
            array_column(GermanState::cases(), 'value'),
            array_keys(array_filter($lines['states'])),
        );
    }

    /** @return iterable<array{string}> */
    public static function locales(): iterable
    {
        yield ['en'];
        yield ['de'];
    }

    private function error(mixed $value, GermanPlz $rule): ?string
    {
        $errors = Validator::make(['plz' => $value], ['plz' => $rule])->errors();

        return $errors->isEmpty() ? null : $errors->first('plz');
    }
}
