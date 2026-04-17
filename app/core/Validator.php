<?php
class Validator
{
    private array $errors = [];

    public function required(string $key, $value, string $message): self
    {
        if (trim((string) $value) === '') {
            $this->errors[$key] = $message;
        }
        return $this;
    }

    public function email(string $key, string $value, string $message): self
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$key] = $message;
        }
        return $this;
    }

    public function phone(string $key, string $value, string $message): self
    {
        if (!preg_match('/^[0-9\+\-\s]{7,20}$/', $value)) {
            $this->errors[$key] = $message;
        }
        return $this;
    }

    public function numeric(string $key, $value, string $message): self
    {
        if (!is_numeric($value) || $value <= 0) {
            $this->errors[$key] = $message;
        }
        return $this;
    }

    public function date(string $key, string $value, string $message): self
    {
        $dt = DateTime::createFromFormat('Y-m-d', $value);
        if (!$dt || $dt->format('Y-m-d') !== $value) {
            $this->errors[$key] = $message;
        }
        return $this;
    }

    public function minLength(string $key, string $value, int $length, string $message): self
    {
        if (strlen(trim($value)) < $length) {
            $this->errors[$key] = $message;
        }
        return $this;
    }

    public function matches(string $key, string $value, string $compare, string $message): self
    {
        if ($value !== $compare) {
            $this->errors[$key] = $message;
        }
        return $this;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function first(string $key, string $default = ''): string
    {
        return $this->errors[$key] ?? $default;
    }
}
