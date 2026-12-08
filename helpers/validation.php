<?php

function valid_date(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        return false;
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function validate_fields(array $input, array $rules): array
{
    $errors = [];
    foreach ($rules as $field => [$label, $type, $limit, $required]) {
        $value = trim($input[$field] ?? '');
        if ($value === '') {
            if ($required) {
                $errors[$field] = $label . ' is required.';
            }
            continue;
        }
        $message = match ($type) {
            'text' => mb_strlen($value) > $limit ? "must be $limit characters or fewer" : null,
            'integer' => filter_var($value, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => $limit[0], 'max_range' => $limit[1]],
            ]) === false ? "must be a whole number between $limit[0] and $limit[1]" : null,
            'money' => !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $value) || (float) $value < $limit
                ? 'must be a valid amount with up to two decimal places' : null,
            'date' => !valid_date($value) ? 'must be a valid date' : null,
            'choice' => !in_array($value, $limit, true) ? 'must be one of the available options' : null,
        };
        if ($message !== null) {
            $errors[$field] = $label . ' ' . $message . '.';
        }
    }
    return $errors;
}

function invalid_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' is-invalid' : '';
}

function field_feedback(array $errors, string $field): string
{
    return isset($errors[$field])
        ? '<div class="invalid-feedback d-block">' . e($errors[$field]) . '</div>'
        : '';
}
