-- A password_hash() hash; null for users who can't sign in with a password.
alter table users add column password varchar(255);
