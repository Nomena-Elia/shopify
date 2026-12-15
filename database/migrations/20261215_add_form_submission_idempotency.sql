CREATE TABLE IF NOT EXISTS form_submission (
    token TEXT PRIMARY KEY,
    user_id INTEGER,
    result_path TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE SET NULL
);
