<?php
/**
 * Mediflow — Session Helper
 * Supports tab-specific sessions via X-Session-ID header.
 */

$sid = $_SERVER['HTTP_X_SESSION_ID'] ?? null;

if ($sid && preg_match('/^[a-zA-Z0-9,-]{1,128}$/', $sid)) {
    session_id($sid);
}

session_start();
