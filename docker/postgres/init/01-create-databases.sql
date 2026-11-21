-- Runs once on first initialisation of a fresh cluster (docker-entrypoint-initdb.d).
-- The default database ai_line_oa_saas is created by POSTGRES_DB.

CREATE DATABASE ai_line_oa_saas_test;

\c ai_line_oa_saas
CREATE EXTENSION IF NOT EXISTS vector;
CREATE EXTENSION IF NOT EXISTS pgcrypto;
CREATE EXTENSION IF NOT EXISTS citext;

\c ai_line_oa_saas_test
CREATE EXTENSION IF NOT EXISTS vector;
CREATE EXTENSION IF NOT EXISTS pgcrypto;
CREATE EXTENSION IF NOT EXISTS citext;
