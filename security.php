<?php
session_start();

/** Papar teks dengan selamat | Display text safely */
function escape(string $text): string
{
 return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/** Satu token rawak bagi setiap sesi | One random token for each session */
function csrfToken(): string
{
 $_SESSION['csrfToken'] ??= bin2hex(random_bytes(32));
 return $_SESSION['csrfToken'];
}

function isValidToken(string $token): bool
{
 return hash_equals(csrfToken(), $token);
}