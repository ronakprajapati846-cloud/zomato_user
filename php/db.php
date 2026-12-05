<?php
/**
 * db.php — DEPRECATED
 *
 * This project now uses Firebase (Firestore + Realtime Database) exclusively.
 * MySQL / mysqli has been removed.
 *
 * This stub exists so that any old includes don't produce a fatal error.
 * $conn is set to null — any code still using it will fail gracefully
 * (the calling file should have been migrated already).
 */
$conn = null;

// Log a warning if old code still calls this file
error_log('[Cravingo] db.php included — this file is deprecated. Migrate to Firebase.');
