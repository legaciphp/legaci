create table users (
    id bigint primary key auto_increment,
    name varchar(255) not null,
    email varchar(255) not null unique,
    created_at datetime not null default current_timestamp
);

-- API tokens: only a SHA-256 hash of each token is stored.
create table api_tokens (
    id bigint primary key auto_increment,
    user_id bigint not null,
    name varchar(255) not null,
    hash char(64) not null unique,
    created_at varchar(32) not null,
    last_used_at varchar(32),
    foreign key (user_id) references users (id) on delete cascade
);

-- down
drop table api_tokens;
drop table users;
