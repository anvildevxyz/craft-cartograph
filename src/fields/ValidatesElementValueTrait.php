<?php

declare(strict_types=1);

namespace anvildevxyz\cartograph\fields;

use craft\base\ElementInterface;

/**
 * Runs a field's element value check on Craft 5 and on Craft 6.
 *
 * An invalid value from the request normalizes to `null`, so the check must
 * also run for an empty value. Otherwise a save with an invalid value clears
 * the stored value and reports success.
 *
 * - Craft 5 runs `getElementValidationRules()`. The rule sets
 *   `skipOnEmpty => false`, because Yii skips a rule for an empty value.
 * - Craft 6 runs `getElementRules()`, which the yii2-adapter does not bridge
 *   for elements. The rule is implicit, because Laravel skips a non-implicit
 *   rule for a `null` value of a field that is not required.
 */
trait ValidatesElementValueTrait
{
    /**
     * Returns the error messages for the element's value of this field.
     *
     * @return list<string>
     */
    abstract protected function elementValueErrors(ElementInterface $element): array;

    public function getElementValidationRules(): array
    {
        return [
            [
                function(ElementInterface $element): void {
                    foreach ($this->elementValueErrors($element) as $error) {
                        $element->addError("field:{$this->handle}", $error);
                    }
                },
                'skipOnEmpty' => false,
            ],
        ];
    }

    /**
     * Craft 6 only: the same check as a Laravel rule.
     *
     * @return array<int, mixed>
     */
    public function getElementRules(ElementInterface $element): array
    {
        $errors = fn(): array => $this->elementValueErrors($element);

        return [
            new class($element, $errors) implements \Illuminate\Contracts\Validation\ValidationRule {
                /**
                 * Laravel runs an implicit rule for a `null` value too.
                 */
                public bool $implicit = true;

                /**
                 * @param \Closure(): list<string> $errors
                 */
                public function __construct(
                    private readonly ElementInterface $element,
                    private readonly \Closure $errors,
                ) {
                }

                public function validate(string $attribute, mixed $value, \Closure $fail): void
                {
                    // Like Craft 5: the default and live scenarios only, not
                    // draft autosaves.
                    $scenario = $this->element->ruleset->getScenario();
                    if (!in_array($scenario, [
                        \CraftCms\Cms\Element\Validation\ElementRules::SCENARIO_DEFAULT,
                        \CraftCms\Cms\Element\Validation\ElementRules::SCENARIO_LIVE,
                    ], true)) {
                        return;
                    }

                    foreach (($this->errors)() as $error) {
                        $fail($error);
                    }
                }
            },
        ];
    }
}
