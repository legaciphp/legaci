-- Space-separated scopes, such as "notes:read notes:write"; null grants all.
alter table api_tokens add column scopes text;

-- down
alter table api_tokens drop column scopes;
