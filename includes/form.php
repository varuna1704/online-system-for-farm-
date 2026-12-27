<?php
declare(strict_types=1);

/** A labelled form field with its error message. */
function input(string $name, string $label, array $values, array $errors, array $attrs = []): string
{
    $type = $attrs['type'] ?? 'text';
    $hint = $attrs['hint'] ?? '';
    unset($attrs['hint'], $attrs['type']);
    $required = !array_key_exists('optional', $attrs);
    unset($attrs['optional']);
    $error = $errors[$name] ?? '';
    $about = trim(($hint ? "$name-hint " : '') . ($error ? "$name-error" : ''));
    $html = '<div class="field' . ($error ? ' has-error' : '') . '"><label for="' . $name . '">' . h($label) . ($required ? '' : ' (optional)') . '</label>';
    if ($hint) {
        $html .= '<p class="hint" id="' . $name . '-hint">' . h($hint) . '</p>';
    }
    $common = ' id="' . $name . '" name="' . $name . '"' . ($required ? ' required' : '') . ($about ? ' aria-describedby="' . $about . '"' : '') . ($error ? ' aria-invalid="true"' : '');
    foreach ($attrs as $key => $value) {
        $common .= ' ' . $key . '="' . h($value) . '"';
    }
    $value = $type === 'password' ? '' : ($values[$name] ?? '');
    $html .= $type === 'textarea'
        ? "<textarea$common rows=\"3\">" . h($value) . '</textarea>'
        : "<input type=\"$type\"$common" . ($type === 'file' ? '' : ' value="' . h($value) . '"') . '>';
    if ($error) {
        $html .= '<p class="error" id="' . $name . '-error">' . h($error) . '</p>';
    }
    return $html . '</div>';
}
