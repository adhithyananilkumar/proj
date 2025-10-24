<?php

function h(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function status_options(): array {
    return ['Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled'];
}

function generate_short_id(int $length = 8): string {
    // URL/print friendly: remove ambiguous chars
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $max = strlen($alphabet) - 1;
    $bytes = random_bytes($length);
    $id = '';
    for ($i = 0; $i < $length; $i++) {
        $id .= $alphabet[ord($bytes[$i]) % ($max + 1)];
    }
    return $id;
}
