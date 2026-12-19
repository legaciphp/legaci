-- The database cache store, which rate limits count in, shared by every worker.
create table cache_entries (
    name varchar(255) primary key,
    value text not null,
    expires_at bigint
);

-- down
drop table cache_entries;
