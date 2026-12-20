<?php
/**
 * Application configuration.
 * Change the database credentials and the demonstration library location
 * before deploying the project on another computer/server.
 */

$projectRoot = realpath(dirname(__DIR__));
$documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$baseUrl = '';

if ($projectRoot !== false && $documentRoot !== false && str_starts_with($projectRoot, $documentRoot)) {
    $baseUrl = str_replace(DIRECTORY_SEPARATOR, '/', substr($projectRoot, strlen($documentRoot)));
}

define('BASE_URL', rtrim($baseUrl, '/'));
define('APP_NAME', 'Κεντρική Δημοτική Βιβλιοθήκη Αθήνας');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'municipal_library');
define('DB_USER', 'root');
define('DB_PASS', '');

// The registration codes are supplied in the coursework brief.
define('MEMBER_REGISTRATION_CODE', 'MEMB2026');
define('LIBRARIAN_REGISTRATION_CODE', 'LIBR2026');

// Location details for the Central Municipal Library of Athens.
// The map marker is an approximate pin for the Domokou 2 address.
define('LIBRARY_LATITUDE', 37.9956);
define('LIBRARY_LONGITUDE', 23.7228);
define('LIBRARY_ADDRESS', 'Δομοκού 2, Σταθμός Λαρίσης, Αθήνα 10440');
define('LIBRARY_PHONE', '210 8846011 · 210 8236635');
define('LIBRARY_HOURS', 'Δευτέρα, Τρίτη και Παρασκευή: 09:00–17:00 · Τετάρτη και Πέμπτη: 11:00–19:00 · Πρώτο Σάββατο κάθε μήνα: 10:00–14:00');
