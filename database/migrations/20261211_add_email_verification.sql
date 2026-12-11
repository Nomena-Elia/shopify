BEGIN;

-- ALTER TABLE user ADD COLUMN email_verified_at TEXT DEFAULT NULL;
ALTER TABLE user ADD COLUMN pending_email TEXT DEFAULT NULL;

UPDATE user
SET email_verified_at = CURRENT_TIMESTAMP
WHERE email_verified_at IS NULL;

CREATE TABLE email_verification_token (
    id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL,
    target_email VARCHAR(255) NOT NULL,
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    used_at TEXT,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);

CREATE UNIQUE INDEX idx_user_pending_email
    ON user(pending_email)
    WHERE pending_email IS NOT NULL;

CREATE INDEX idx_email_verification_token_user
    ON email_verification_token(user_id, expires_at, used_at);

COMMIT;
