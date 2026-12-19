-- The database queue: jobs waiting or running, and jobs that failed for good.
create table jobs (
    id bigint primary key auto_increment,
    queue varchar(255) not null,
    payload text not null,
    attempts integer not null default 0,
    available_at bigint not null,
    reserved_at bigint,
    created_at bigint not null
);

create index jobs_queue_available_at on jobs (queue, available_at);

create table failed_jobs (
    id bigint primary key auto_increment,
    queue varchar(255) not null,
    payload text not null,
    exception text not null,
    failed_at varchar(32) not null
);

-- down
drop table failed_jobs;
drop table jobs;
