<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function flash(Session $session, string $key, string $message = ''): ?string
{
    if ($message !== '') {
        $session->set('flash.' . $key, $message);
        return null;
    }
    $value = $session->get('flash.' . $key);
    $session->remove('flash.' . $key);
    return $value;
}

function formatMoney($value): string
{
    return number_format((float) $value, 2, '.', ',');
}

function calculateEmi(float $principal, float $annualRate, int $termMonths): float
{
    if ($termMonths <= 0 || $annualRate <= 0) {
        return 0.0;
    }
    $monthlyRate = $annualRate / 12 / 100;
    return ($principal * $monthlyRate) / (1 - pow(1 + $monthlyRate, -$termMonths));
}

function humanDate(string $date): string
{
    return date('M j, Y', strtotime($date));
}
