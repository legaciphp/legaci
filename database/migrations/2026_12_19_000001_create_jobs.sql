-- The database queue: jobs waiting or running, and jobs that failed for good.
create table jobs (
    id integer primary key autoincrement,
    queue varchar(255) not null,
    payload text not null,
    attempts integer not null default 0,
    available_at integer not null,
    reserved_at integer,
    created_at integer not null
);

create index jobs_queue_available_at on jobs (queue, available_at);

create table failed_jobs (
    id integer primary key autoincrement,
    queue varchar(255) not null,
    payload text not null,
    exception text not null,
    failed_at varchar(32) not null
);

-- down
drop table failed_jobs;
drop table jobs;
