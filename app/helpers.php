<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function old_value(array $old, string $field): string
{
    return e($old[$field] ?? '');
}

function error_message(array $errors, string $field): string
{
    return e($errors[$field] ?? '');
}

function has_error(array $errors, string $field): bool
{
    return isset($errors[$field]);
}