<?php

declare(strict_types=1);

/**
 * Contains the SubstitutionTemplateTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Konekt\AppShell\Widgets\Support\DataPath;
use Konekt\AppShell\Widgets\Support\SubstitutionTemplate;
use PHPUnit\Framework\TestCase;

class SubstitutionTemplateTest extends TestCase
{
    /** @test */
    public function the_bare_model_template_returns_the_model_itself()
    {
        $model = $this->model();

        $this->assertSame($model, SubstitutionTemplate::of('$model')->resolve($model));
    }

    /** @test */
    public function a_single_path_template_keeps_the_data_type_of_the_value()
    {
        $this->assertSame(42, SubstitutionTemplate::of('$model.count')->resolve($this->model()));
        $this->assertSame(12.5, SubstitutionTemplate::of('$model.amount')->resolve($this->model()));
        $this->assertSame(true, SubstitutionTemplate::of('$model.is_active')->resolve($this->model()));
    }

    /** @test */
    public function nested_attributes_array_keys_and_method_calls_can_be_resolved()
    {
        $model = $this->model();

        $this->assertSame('Bucharest', SubstitutionTemplate::of('$model.address.city')->resolve($model));
        $this->assertSame('blue', SubstitutionTemplate::of('$model.settings.color')->resolve($model));
        $this->assertSame('Giraffe Ltd.', SubstitutionTemplate::of('$model.fullName()')->resolve($model));
        $this->assertSame('BUCHAREST', SubstitutionTemplate::of('$model.address.upperCity()')->resolve($model));
    }

    /** @test */
    public function a_null_value_or_a_null_in_the_chain_resolves_to_an_empty_string()
    {
        $this->assertSame('', SubstitutionTemplate::of('$model.nothing')->resolve($this->model()));
        $this->assertSame('', SubstitutionTemplate::of('$model.nothing.city')->resolve($this->model()));
    }

    /** @test */
    public function multiple_paths_are_interpolated_into_a_string()
    {
        $this->assertSame(
            '12.5 EUR [VAT 2.38 EUR]',
            SubstitutionTemplate::of('$model.amount $model.currency [VAT $model.vat $model.currency]')->resolve($this->model()),
        );
        $this->assertSame('Count: 42', SubstitutionTemplate::of('Count: $model.count')->resolve($this->model()));
        $this->assertSame('Bucharest/', SubstitutionTemplate::of('$model.address.city/$model.nothing')->resolve($this->model()));
    }

    /** @test */
    public function templates_without_model_references_are_returned_as_they_are()
    {
        $this->assertSame('', SubstitutionTemplate::of('')->resolve($this->model()));
        $this->assertSame('Hello world', SubstitutionTemplate::of('Hello world')->resolve($this->model()));
        $this->assertSame('$model. is not a path', SubstitutionTemplate::of('$model. is not a path')->resolve($this->model()));
    }

    /** @test */
    public function the_same_template_resolves_the_values_of_the_actual_model()
    {
        $template = SubstitutionTemplate::of('$model.address.city: $model.count');
        $other = $this->model();
        $other->count = 7;
        $other->address->city = 'Vienna';

        $this->assertSame('Bucharest: 42', $template->resolve($this->model()));
        $this->assertSame('Vienna: 7', $template->resolve($other));
        $this->assertSame('Bucharest: 42', SubstitutionTemplate::of('$model.address.city: $model.count')->resolve($this->model()));
    }

    /** @test */
    public function data_paths_can_be_walked_directly()
    {
        $this->assertSame('Bucharest', DataPath::of('address.city')->walk($this->model()));
        $this->assertSame('x', DataPath::of('a.b')->walk(['a' => ['b' => 'x']]));
        $this->assertSame('', DataPath::of('a.b')->walk(null));
    }

    private function model(): object
    {
        return new class () {
            public int $count = 42;

            public float $amount = 12.5;

            public float $vat = 2.38;

            public string $currency = 'EUR';

            public bool $is_active = true;

            public ?string $nothing = null;

            public array $settings = ['color' => 'blue'];

            public object $address;

            public function __construct()
            {
                $this->address = new class () {
                    public string $city = 'Bucharest';

                    public function upperCity(): string
                    {
                        return strtoupper($this->city);
                    }
                };
            }

            public function fullName(): string
            {
                return 'Giraffe Ltd.';
            }
        };
    }
}
