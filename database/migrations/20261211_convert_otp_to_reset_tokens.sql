BEGIN;

ALTER TABLE jeton RENAME COLUMN code_hash TO token_hash;

DELETE FROM jeton;

CREATE UNIQUE INDEX idx_jeton_token_hash ON jeton(token_hash);
CREATE INDEX idx_jeton_user_active ON jeton(user_id, expires_at, used_at);

COMMIT;
