<?php
// Configuración de base de datos SQLite (sin necesidad de MySQL)
define('DB_PATH', __DIR__ . '/../data/marketing.db');

function getDB() {
    $dir = dirname(DB_PATH);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    
    $db = new PDO('sqlite:' . DB_PATH);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("PRAGMA journal_mode=WAL");
    return $db;
}

function initDB() {
    $db = getDB();
    
    $db->exec("CREATE TABLE IF NOT EXISTS campaigns (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        type TEXT NOT NULL DEFAULT 'organic',
        status TEXT NOT NULL DEFAULT 'active',
        start_date TEXT NOT NULL,
        end_date TEXT NOT NULL,
        objective TEXT,
        budget REAL DEFAULT 0,
        created_at TEXT DEFAULT (datetime('now'))
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS phases (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        campaign_id INTEGER NOT NULL,
        name TEXT NOT NULL,
        description TEXT,
        week_start INTEGER NOT NULL,
        week_end INTEGER NOT NULL,
        color TEXT DEFAULT '#4f46e5',
        status TEXT DEFAULT 'pending',
        FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS phase_tasks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        phase_id INTEGER NOT NULL,
        task TEXT NOT NULL,
        done INTEGER DEFAULT 0,
        FOREIGN KEY (phase_id) REFERENCES phases(id) ON DELETE CASCADE
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS social_networks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        campaign_id INTEGER NOT NULL,
        network TEXT NOT NULL,
        handle TEXT,
        goal TEXT,
        post_frequency TEXT,
        active INTEGER DEFAULT 1,
        FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS content_posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        campaign_id INTEGER NOT NULL,
        phase_id INTEGER,
        network TEXT NOT NULL,
        content_type TEXT NOT NULL,
        title TEXT NOT NULL,
        description TEXT,
        scheduled_date TEXT,
        status TEXT DEFAULT 'draft',
        notes TEXT,
        created_at TEXT DEFAULT (datetime('now')),
        FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE
    )");

    return $db;
}

initDB();
