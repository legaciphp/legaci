create table users (
    id integer primary key autoincrement,
    name varchar(255) not null,
    email varchar(255) not null unique,
    created_at varchar(32) not null default current_timestamp
);

-- API tokens: only a SHA-256 hash of each token is stored.
create table api_tokens (
    id integer primary key autoincrement,
    user_id integer not null references users (id) on delete cascade,
    name varchar(255) not null,
    hash char(64) not null unique,
    created_at varchar(32) not null,
    last_used_at varchar(32)
);

-- down
drop table api_tokens;
drop table users;
