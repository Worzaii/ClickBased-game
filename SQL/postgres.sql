-- Cleaning up tables for testing, remove line before production
DROP TABLE IF EXISTS
    bank_transactions,
    player_states,
    player_profiles,
    users,
    user_statuses,
    weapons,
    cities,
    message_users,
    messages
    CASCADE;
-- ^^^^^^^^^

-- =====================
-- Reference tables
-- =====================

CREATE TABLE cities
(
    id   SERIAL PRIMARY KEY,
    name TEXT UNIQUE NOT NULL
);

CREATE TABLE weapons
(
    id    SERIAL PRIMARY KEY,
    label TEXT UNIQUE NOT NULL
);

CREATE TABLE user_statuses
(
    id    SERIAL PRIMARY KEY,
    label TEXT UNIQUE NOT NULL
);

-- =====================
-- Core user table
-- =====================

CREATE TABLE users
(
    id            SERIAL PRIMARY KEY,
    username      TEXT        NOT NULL UNIQUE,
    password_hash TEXT        NOT NULL,
    email         TEXT        NOT NULL UNIQUE,
    created_at    TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- =====================
-- User profile (1:1)
-- =====================

CREATE TABLE player_profiles
(
    user_id    INT PRIMARY KEY
        REFERENCES users (id) ON DELETE CASCADE,

    avatar_url TEXT NOT NULL DEFAULT '/imgs/nopic.png',
    bio        TEXT,
    city_id    INT REFERENCES cities (id)
);

-- =====================
-- Player game state (1:1)
-- =====================

CREATE TABLE player_states
(
    user_id    INT PRIMARY KEY
        REFERENCES users (id) ON DELETE CASCADE,

    bank       BIGINT         NOT NULL DEFAULT 0,
    health     INT            NOT NULL DEFAULT 100,
    bullets    INT            NOT NULL DEFAULT 0,
    points     BIGINT         NOT NULL DEFAULT 0,
    exp        NUMERIC(10, 3) NOT NULL DEFAULT 0,

    status_id  INT            NOT NULL
        REFERENCES user_statuses (id),

    weapon_id  INT
        REFERENCES weapons (id),

    updated_at TIMESTAMPTZ    NOT NULL DEFAULT now()
);

-- =====================
-- Bank transactions (event log)
-- =====================

CREATE TABLE bank_transactions
(
    id         SERIAL PRIMARY KEY,

    user_id    INT         NOT NULL
        REFERENCES users (id) ON DELETE CASCADE,

    amount     BIGINT      NOT NULL,
    reason     TEXT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_bank_transactions_user
    ON bank_transactions (user_id);

CREATE TABLE messages
(
    id         SERIAL PRIMARY KEY,

    sender_id  INT         NOT NULL
        REFERENCES users (id) ON DELETE CASCADE,

    subject    TEXT,
    body       TEXT        NOT NULL,

    created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE message_users
(
    message_id INT     NOT NULL
        REFERENCES messages (id) ON DELETE CASCADE,

    user_id    INT     NOT NULL
        REFERENCES users (id) ON DELETE CASCADE,

    is_read    BOOLEAN NOT NULL DEFAULT false,
    is_deleted BOOLEAN NOT NULL DEFAULT false,

    PRIMARY KEY (message_id, user_id)
);
CREATE INDEX idx_message_users_inbox
    ON message_users (user_id, is_deleted, is_read);

CREATE INDEX idx_messages_sender
    ON messages (sender_id);


-- =====================
-- Seeding reference data
-- =====================

INSERT INTO user_statuses (label)
VALUES ('alive'),
       ('jailed'),
       ('banned');

INSERT INTO weapons (label)
VALUES ('none'),
       ('knife'),
       ('pistol'),
       ('rifle');
