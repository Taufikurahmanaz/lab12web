<?php
declare(strict_types=1);

class Form
{
    public static function input(string $name, string $label, string $value = '', string $type = 'text', bool $required = false): string
    {
        $requiredAttribute = $required ? ' required' : '';

        return '<label class="form-field">' . e($label)
            . '<input type="' . e($type) . '" name="' . e($name) . '" value="' . e($value) . '"'
            . $requiredAttribute . '></label>';
    }

    public static function textarea(string $name, string $label, string $value = '', bool $required = false): string
    {
        $requiredAttribute = $required ? ' required' : '';

        return '<label class="form-field">' . e($label)
            . '<textarea name="' . e($name) . '" rows="8"' . $requiredAttribute . '>'
            . e($value) . '</textarea></label>';
    }

    public static function csrf(): string
    {
        return Auth::csrfField();
    }
}
