-- EnyaShoeCare SQLite export; intentionally excludes user/admin accounts.
PRAGMA foreign_keys = OFF;
BEGIN TRANSACTION;
CREATE TABLE "articles" ("id" integer primary key autoincrement not null, "title" varchar not null, "slug" varchar not null, "excerpt" text not null, "content" text not null, "category" varchar not null, "thumbnail" varchar, "published_at" datetime, "status" varchar not null default 'draft', "created_at" datetime, "updated_at" datetime);
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));
CREATE TABLE "company_profiles" ("id" integer primary key autoincrement not null, "name" varchar not null, "tagline" varchar, "description" text, "history" text, "vision" text, "mission" text, "address" text, "whatsapp" varchar, "email" varchar, "operating_hours" text, "service_area" varchar, "social_links" text, "image" varchar, "is_active" tinyint(1) not null default '0', "created_at" datetime, "updated_at" datetime);
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);
CREATE TABLE "galleries" ("id" integer primary key autoincrement not null, "title" varchar not null, "description" text, "category" varchar not null, "before_image" varchar not null, "after_image" varchar not null, "status" varchar not null default 'draft', "documented_at" date, "created_at" datetime, "updated_at" datetime);
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);
CREATE TABLE "password_reset_tokens" ("email" varchar not null, "token" varchar not null, "created_at" datetime, primary key ("email"));
CREATE TABLE "services" ("id" integer primary key autoincrement not null, "name" varchar not null, "description" text not null, "price" numeric not null, "duration" varchar not null, "image" varchar, "category" varchar not null, "status" varchar not null default ('Tersedia'), "created_at" datetime, "updated_at" datetime);
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "email_verified_at" datetime, "password" varchar not null, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "is_admin" tinyint(1) not null default '0');
CREATE UNIQUE INDEX "articles_slug_unique" on "articles" ("slug");
CREATE INDEX "articles_status_published_at_index" on "articles" ("status", "published_at");
CREATE INDEX "cache_expiration_index" on "cache" ("expiration");
CREATE INDEX "cache_locks_expiration_index" on "cache_locks" ("expiration");
CREATE INDEX "company_profiles_is_active_index" on "company_profiles" ("is_active");
CREATE INDEX "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs" ("uuid");
CREATE INDEX "galleries_status_documented_at_index" on "galleries" ("status", "documented_at");
CREATE INDEX "jobs_queue_index" on "jobs" ("queue");
CREATE INDEX "sessions_last_activity_index" on "sessions" ("last_activity");
CREATE INDEX "sessions_user_id_index" on "sessions" ("user_id");
CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");
CREATE INDEX "users_is_admin_index" on "users" ("is_admin");
INSERT INTO "articles" ("id", "title", "slug", "excerpt", "content", "category", "thumbnail", "published_at", "status", "created_at", "updated_at") VALUES (1, 'Cara Merawat Sepatu Putih agar Tetap Bersih', 'cara-merawat-sepatu-putih', 'Kebiasaan sederhana untuk membantu menjaga sepatu putih tetap bersih di antara jadwal perawatan.', 'Bersihkan debu setelah sepatu digunakan dan hindari menyimpan sepatu dalam keadaan lembap.

Gunakan sikat lembut serta pembersih yang sesuai dengan material. Coba produk pada area kecil terlebih dahulu, terutama untuk bahan yang sensitif.

Keringkan sepatu secara alami di tempat teduh. Hindari panas langsung yang dapat memengaruhi bahan dan lem.', 'Tips Perawatan', NULL, '2026-12-05 15:24:48', 'published', '2026-12-05 15:24:48', '2026-12-05 15:24:48');
INSERT INTO "articles" ("id", "title", "slug", "excerpt", "content", "category", "thumbnail", "published_at", "status", "created_at", "updated_at") VALUES (2, 'Panduan Perawatan Sepatu Berbahan Suede', 'panduan-perawatan-sepatu-suede', 'Kenali langkah dasar merawat suede dan kapan sebaiknya meminta bantuan perawatan khusus.', 'Gunakan sikat khusus suede yang kering untuk mengangkat debu dengan gerakan searah. Hindari menggosok terlalu keras karena tekstur suede mudah berubah.

Jika terkena cairan, tepuk perlahan menggunakan kain bersih dan biarkan kering alami. Jangan menggunakan pemanas langsung.

Untuk noda membandel, pilih perawatan yang sesuai dengan karakter suede dan konsultasikan kondisi sepatu sebelum proses dilakukan.', 'Material', NULL, '2026-12-05 15:24:48', 'published', '2026-12-05 15:24:48', '2026-12-05 15:24:48');
INSERT INTO "articles" ("id", "title", "slug", "excerpt", "content", "category", "thumbnail", "published_at", "status", "created_at", "updated_at") VALUES (3, 'Perbedaan Fast Clean dan Deep Clean', 'perbedaan-fast-clean-dan-deep-clean', 'Pahami perbedaan cakupan layanan agar dapat memilih perawatan sesuai kondisi sepatu.', 'Fast Clean ditujukan untuk pembersihan ringan pada kotoran sehari-hari. Deep Clean mencakup pembersihan yang lebih menyeluruh untuk sepatu yang memerlukan perhatian ekstra.

Kondisi, material, dan tingkat kotoran sepatu dapat memengaruhi pilihan layanan. Konsultasikan kondisi sepatu sebelum memilih treatment.', 'Layanan', NULL, '2026-12-05 15:24:48', 'published', '2026-12-05 15:24:48', '2026-12-05 15:24:48');
INSERT INTO "company_profiles" ("id", "name", "tagline", "description", "history", "vision", "mission", "address", "whatsapp", "email", "operating_hours", "service_area", "social_links", "image", "is_active", "created_at", "updated_at") VALUES (1, 'EnyaShoeCare', 'Premium Shoe Care', 'EnyaShoeCare menyediakan layanan perawatan sepatu mulai dari cleaning, treatment hingga repaint dengan perhatian pada material dan kebutuhan sepatu.', 'EnyaShoeCare membantu merawat sepatu agar tetap bersih, nyaman, dan siap menemani aktivitas. Setiap pasang ditangani dengan memperhatikan jenis bahan dan kebutuhan perawatannya.', NULL, NULL, 'Jl. H. Maksum, RT.04/RW.02, Sawangan Baru, Kec. Sawangan, Kota Depok, Jawa Barat.', '0857 7015 9694', 'enyashoecare@gmail.com', 'Senin–Sabtu, pukul 09.00–17.00 WIB.', 'Melayani area Sawangan dan sekitarnya.', NULL, NULL, 1, '2026-12-05 15:24:48', '2026-12-05 15:24:48');
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (4, '2026_10_08_170850_create_services_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (5, '2026_12_05_125706_create_articles_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (6, '2026_12_05_125709_create_company_profiles_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (7, '2026_12_05_125712_create_galleries_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (8, '2026_12_05_125718_add_is_admin_to_users_table', 1);
INSERT INTO "migrations" ("id", "migration", "batch") VALUES (9, '2026_12_05_125719_make_service_image_nullable', 1);
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (1, 'Deep Clean', 'Pembersihan menyeluruh untuk sepatu yang kotor dan membutuhkan perawatan ekstra.', 35000, '2-3 Hari', 'services/deep-clean.jpg', 'Cleaning', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (2, 'Fast Clean', 'Layanan cuci sepatu ringan untuk menghilangkan debu dan kotoran sehari-hari.', 25000, '1-2 Hari', 'services/fast-clean.jpg', 'Cleaning', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (3, 'Suede Care', 'Perawatan khusus untuk sepatu berbahan suede agar tetap bersih dan terawat.', 40000, '2-3 Hari', 'services/suede-care.jpg', 'Special Care', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (4, 'Leather Care', 'Perawatan sepatu kulit untuk membersihkan dan menjaga kualitas bahan kulit.', 45000, '2-3 Hari', 'services/leather-care.jpg', 'Special Care', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (5, 'Whitening', 'Perawatan khusus untuk membantu mengembalikan tampilan putih pada sepatu.', 40000, '2-3 Hari', 'services/whitening.jpg', 'Treatment', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (6, 'Unyellowing', 'Treatment untuk membantu mengurangi warna kuning pada bagian sol sepatu.', 50000, '3-4 Hari', 'services/unyellowing.jpg', 'Treatment', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (7, 'Repaint', 'Pengecatan ulang sepatu untuk memperbarui warna dan tampilan sepatu.', 75000, '4-5 Hari', 'services/repaint.jpg', 'Repair', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (8, 'Sole Treatment', 'Perawatan bagian sol sepatu agar terlihat lebih bersih dan terawat.', 30000, '2-3 Hari', 'services/repaint-midsole.jpg', 'Treatment', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (9, 'Helmet Cleaning', 'Layanan pembersihan helm agar tetap bersih dan nyaman digunakan.', 50000, '6-12 Jam', 'services/helmet-cleaning.jpg', 'Express', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
INSERT INTO "services" ("id", "name", "description", "price", "duration", "image", "category", "status", "created_at", "updated_at") VALUES (10, 'Bag Cleaning', 'Layanan pembersihan dan perawatan tas serta topi agar tetap bersih dan nyaman digunakan.', 35000, '2-3 Hari', 'services/bag-cleaning.jpg', 'Cleaning', 'Tersedia', '2026-12-05 15:24:47', '2026-12-05 15:24:47');
COMMIT;
PRAGMA foreign_keys = ON;
