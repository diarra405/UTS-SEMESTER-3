-- SQLite Dump for ppm-biodata

CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES ('4', '2026_12_05_000000_create_biodatas_table', '2');

CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime);

INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES ('1', 'Test User', 'test@example.com', '2026-12-05 07:28:52', '$2y$12$IgBisTPQBTNRBmf4Cg3gy.NvtDALZysDvylNnWwBqnj39c9Z8l5tO', 'ZHePec7ijD', '2026-12-05 07:28:52', '2026-12-05 07:28:52');
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES ('2', 'Admin Akademik', 'admin@ppm.ac.id', NULL, '$2y$12$GFlCkYhYtJE3tt2RAV9TBuLc7fd6VLH/LQ1CvQx9EPiZxx./A3yV6', NULL, '2026-12-05 08:09:18', '2026-12-05 08:09:18');

CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));


CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));

INSERT INTO "sessions" ("id", "user_id", "ip_address", "user_agent", "payload", "last_activity") VALUES ('kNzRhUye4mBAnnKqfu195sJMKUzOxlKwf623DBQy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJoa3g4WmlzeUl2TXZrUzM5TnBmRXVqeGZpNE1qQU80Qm80djI4SlNXIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', '1796461343');
INSERT INTO "sessions" ("id", "user_id", "ip_address", "user_agent", "payload", "last_activity") VALUES ('vKp5pPjLCnAGpLE34CuNnCuiEMNtScwAZOBu2Dn9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJiZW9XbE1ka3kzbDIwSlk3MGphWU92Rkd5ck9YYmtYYjZaQ09rWFFiIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOnsiaW50ZW5kZWQiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODAwMFwvYmlvZGF0YSJ9fQ==', '1796471927');

CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));


CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));


CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);


CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));


CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);


CREATE TABLE "biodatas" ("id" integer primary key autoincrement not null, "user_id" integer not null, "nim" varchar not null, "nama_lengkap" varchar not null, "program_studi" varchar not null, "jenis_kelamin" varchar check ("jenis_kelamin" in ('L', 'P')) not null, "tanggal_lahir" date not null, "no_hp" varchar not null, "alamat" text not null, "foto" varchar, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);

INSERT INTO "biodatas" ("id", "user_id", "nim", "nama_lengkap", "program_studi", "jenis_kelamin", "tanggal_lahir", "no_hp", "alamat", "foto", "created_at", "updated_at") VALUES ('1', '2', '2210512001', 'Aulia Rahma Putri', 'TI', 'P', '2004-01-15 00:00:00', '081234567801', 'Jl. Merdeka No. 12, Bogor', NULL, '2026-12-05 08:09:18', '2026-12-05 08:09:18');
INSERT INTO "biodatas" ("id", "user_id", "nim", "nama_lengkap", "program_studi", "jenis_kelamin", "tanggal_lahir", "no_hp", "alamat", "foto", "created_at", "updated_at") VALUES ('2', '2', '2210512014', 'Bagas Pratama', 'SI', 'L', '2003-08-02 00:00:00', '081234567802', 'Jl. Sudirman No. 8, Bogor', NULL, '2026-12-05 08:09:18', '2026-12-05 08:09:18');
INSERT INTO "biodatas" ("id", "user_id", "nim", "nama_lengkap", "program_studi", "jenis_kelamin", "tanggal_lahir", "no_hp", "alamat", "foto", "created_at", "updated_at") VALUES ('3', '2', '2210512027', 'Citra Maharani', 'MI', 'P', '2004-05-21 00:00:00', '081234567803', 'Jl. Pajajaran No. 5, Bogor', NULL, '2026-12-05 08:09:18', '2026-12-05 08:09:18');

