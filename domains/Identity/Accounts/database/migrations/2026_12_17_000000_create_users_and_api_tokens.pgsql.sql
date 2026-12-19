create table users (
    id bigserial primary key,
    name varchar(255) not null,
    email varchar(255) not null unique,
    created_at timestamp(0) not null default current_timestamp
);

-- API tokens: only a SHA-256 hash of each token is stored.
create table api_tokens (
    id bigserial primary key,
    user_id bigint not null references users (id) on delete cascade,
    name varchar(255) not null,
    hash char(64) not null unique,
    created_at varchar(32) not null,
    last_used_at varchar(32)
);

-- down
drop table api_tokens;
drop table users;
