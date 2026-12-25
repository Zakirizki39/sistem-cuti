<?php
// Fungsi bantu umum (escape output, redirect, flash message, CSRF)

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function csrfVerify(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(403);
        exit('Token keamanan tidak valid. Silakan kembali dan ulangi.');
    }
}

function formatTanggal(?string $date): string
{
    if (!$date) {
        return '-';
    }
    return date('d-m-Y', strtotime($date));
}

function labelStatus(string $status): string
{
    $map = [
        'menunggu_atasan' => ['Menunggu Atasan', 'warning'],
        'menunggu_hrd'    => ['Menunggu HRD', 'info'],
        'disetujui'       => ['Disetujui', 'success'],
        'ditolak'         => ['Ditolak', 'danger'],
        'dibatalkan'      => ['Dibatalkan', 'muted'],
    ];
    [$teks, $kelas] = $map[$status] ?? [$status, 'muted'];
    return '<span class="badge badge-' . $kelas . '">' . e($teks) . '</span>';
}
