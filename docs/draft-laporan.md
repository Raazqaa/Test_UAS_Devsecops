# Laporan UAS DevOpsSec: LelangSisa

## 1. Cover dan Identitas
Kelompok: ____ | Mata kuliah: DevOpsSec (KBTI210102) | Semester: ____ | Tanggal UAS: ____

| Nama | NIM | Komponen |
|---|---|---|
| | | |

## 2. Pendahuluan
Makanan layak jual yang belum laku sering terbuang. **LelangSisa** (Laravel 13 Blade, PostgreSQL 16, Redis 7, Nginx) memungkinkan penjual melelang makanan sisa sebelum batas waktu dan pembeli memasang penawaran secara atomik (`lockForUpdate`), dilengkapi penutupan lelang otomatis (`auctions:close`), endpoint `/health` (cek DB & Redis), serta `/metrics` (format Prometheus).

Arsitektur: lihat diagram Mermaid di `README.md`.

## 3. Implementasi per Komponen

### a. Repository dan GitFlow
- Struktur repo publik dengan branch `main`, `develop`, `feature/*`, `hotfix/*`, branch protection rules, `.gitignore` memfilter `.env`, `vendor/`, `node_modules/`, `coverage/`, dan `ansible/vault_pass.txt`.
- Bukti: `[screenshot branch GitFlow & branch protection]`
- Status: **Perlu verifikasi manual** (repo publik, minimal 5 commit per anggota, webhook & branch protection).

### b. CI Jenkins dan SonarQube
- Stack CI (`docker-compose.ci.yml`): `registry:2` (`:5000`), `sonarqube:10.7-community` (`:9000`), `sonarqube-db` (`postgres:16-alpine`), dan custom `jenkins` (`:8088`, berisi Docker CLI, Ansible, Python, sonar-scanner CLI `6.2.1.4610`). Seluruh service berstatus **healthy**.
- `Jenkinsfile` declarative: Checkout → Build → Unit Test (Pest + PCOV min 70%) → SAST SonarQube + Quality Gate → Archive Artifact → Deploy Staging → Health Check Staging (3×, jeda 30 detik) → Production Gate (`input` manual) → Deploy Production → Rollback otomatis. Tiap stage memiliki blok `post { failure { ... } }` dan notifikasi Discord.
- Hasil SonarQube scan asli: Quality Gate berubah dari **`ERROR`** (`critical_violations: 3`) menjadi **`OK`** (`critical_violations: 0`, `blocker_violations: 0`, `coverage: 72.9%`, `duplicated_lines_density: 2.0%`, sisa temuan `0`).
- Hasil Pest unit & feature test: **`21 passed (112 assertions)`** (coverage PCOV awal di container PHP 8.3 Alpine: `92.2%`; laporan `clover.xml` yang terbaca SonarQube: `72.9%` karena cakupan file `routes/` & `config/`).
- Bukti: `[screenshot SonarQube dashboard sebelum & sesudah]` `[screenshot Jenkins pipeline hijau & gagal]`
- Kendala & solusi: flag `-Dproject.settings=...` terpecah saat dijalankan dari PowerShell; diatasi dengan menjalankan `sonar-scanner` langsung dari direktori `/workspace/app`.
- Belum dites: eksekusi end-to-end Multibranch Pipeline di UI Jenkins dan GitHub webhook.

### c. Ansible
- Playbook terpisah: `ansible/provision.yml` dan `ansible/deploy.yml` (pull image bertag nomor build dari registry lokal & mendukung rollback).
- Inventory terpisah `inventory/staging/hosts.ini` dan `inventory/production/hosts.ini` dengan `group_vars/` (`staging.yml`, `production.yml`) dan `host_vars/` (`staging-app.yml`, `prod-app.yml`).
- Secret dienkripsi di `ansible/group_vars/all_vault.yml` melalui `scripts/buat-vault.sh` (`ansible/vault_pass.txt` tidak masuk git).
- Bukti uji idempotency `provision.yml` di container uji `debian:bookworm-slim` (dijalankan 2× berurutan):
  - **Run 1:** `ok=11 changed=5 skipped=1 failed=1` (instal base deps, GPG key & repo Docker, Docker Engine/CLI/Compose, OpenJDK 17 berhasil).
  - **Run 2:** `ok=6 changed=0 skipped=6 failed=1` (**`changed=0`** → terbukti idempotent; satu-satunya task gagal adalah `Create shared Docker network` karena container Debian uji tidak memiliki `/var/run/docker.sock`).
- Bukti: `[screenshot output Ansible run 1 & run 2]` `[screenshot file vault terenkripsi]`
- Belum dites: eksekusi `deploy.yml` dan rollback penuh melalui Jenkins.

### d. Continuous Deployment
- Stage Deploy Staging, Health Check Staging (3× jeda 30 detik), approval manual (`Production Gate`), Deploy Production, dan Rollback otomatis sudah didefinisikan di `Jenkinsfile`.
- Bukti: `[screenshot Production Gate approval]` `[screenshot demo rollback SIMULASI_GAGAL]`
- Belum dites: eksekusi live via Jenkins Multibranch Pipeline.

### e. Docker
- `docker/app/Dockerfile` multi-stage Alpine (`php-builder`, `node-builder`, `production`) dengan `HEALTHCHECK` FastCGI `/health`, tanpa tool build (`composer`, `node`, `npm`, `gcc`, `g++`, `make`), tanpa `tests/`, `node_modules/`, maupun `.env`.
- Perbandingan ukuran image:
  - `lelangsisa-app:builder` : **`363MB`**
  - `lelangsisa-app:1.0.0` (`production`) : **`189MB`** (~48% lebih kecil)
- `docker-compose.yml` utama menjalankan `secrets-init`, `db`, `redis`, `app`, `scheduler`, `nginx` (`:8080`), dan `prometheus` (`:9090`) dengan `healthcheck`, `restart: unless-stopped`, named volume, serta 2 named network (`internal` dan shared `lelangsisa-net`). Seluruh 6 service utama berstatus **healthy**.
- Endpoint teruji: `GET /` (HTTP 200), `GET /health` (JSON `status: ok`, DB & Redis `ok`), `GET /metrics` (teks Prometheus lengkap).
- Bukti: `[screenshot docker compose ps]` `[screenshot docker images lelangsisa-app]`
- Kendala & solusi:
  1. `Application::getNamespace()` Laravel 13 membutuhkan `composer.json`; disisakan file minimal 40 byte (`autoload.psr-4` saja) di image production dan `package:discover` dipindahkan ke stage `php-builder`.
  2. `cgi-fcgi` healthcheck mengembalikan HTTP 500 karena `REMOTE_ADDR` kosong pada `TrustProxies`; ditambahkan `REMOTE_ADDR=127.0.0.1`.
  3. Driver log default Docker Desktop adalah `local`; ditambahkan `logging: driver: json-file` (`max-size: 10m`, `max-file: 3`) pada `app`, `scheduler`, dan `nginx` agar terbaca Filebeat.

### f. Monitoring
- Stack (`docker-compose.monitoring.yml`): `alertmanager` (`v0.28.0`, `:9093`), `grafana` (`11.3.1`, `:3000`), `node-exporter` (`v1.8.2`, `:9100`), `cadvisor` (`v0.49.1`, `:8082`), `nginx-exporter` (`1.3.0`, `:9113`).
- Target Prometheus terverifikasi **UP**: `cadvisor`, `lelangsisa-app`, `nginx-exporter`, `node-exporter`, `prometheus`. (`lelangsisa-staging` masih `down` karena belum dideploy.)
- 5 Alert rule termuat (`health: ok`): `ServiceDown`, `HighCPUUsage`, `HighMemoryUsage`, `DiskSpaceCritical`, `HighHTTPErrorRate`.
- Uji alert nyata: `docker stop lelangsisa-mon-node-exporter-1` → Prometheus memicu `ServiceDown` (**`firing`**), Alertmanager menandai **`active`** dengan receiver **`discord`**, lalu container dinyalakan kembali.
- Grafana dashboard (`lelangsisa-overview`): **8 panel** ter-provisioning otomatis.
- Bukti: `[screenshot Prometheus targets UP]` `[screenshot Grafana 8 panel]` `[screenshot notifikasi Discord]`
- Kendala & solusi:
  1. `prom/alertmanager:v0.27.0` gagal membaca `webhook_url_file` Discord; dinaikkan ke `v0.28.0`.
  2. `nginx-exporter` gagal healthcheck `/bin/sh` (image scratch); healthcheck container dinonaktifkan (scrape Prometheus tetap UP).
  3. Query Panel 2 & 3 Grafana kosong karena cAdvisor di Docker Desktop memakai label `id` (bukan `name`); query diubah ke `id=~"/docker.*|/"` dan langsung menampilkan data.

### g. ELK
- Stack (`docker-compose.elk.yml`): Elasticsearch single-node (`8.15.3`, `:9200`, heap `1g`), Logstash (`8.15.3`, heap `512m`), Kibana (`8.15.3`, `:5601`), Filebeat (`8.15.3`). Seluruh service berstatus **healthy**.
- Indeks Elasticsearch terverifikasi (`GET /_cat/indices/nginx-logs-*,app-logs-*`):
  - `nginx-logs-2026.12.28` — **18 docs** (Grok mengekstrak `client_ip`, `method`, `url`, `status_code`, `response_time`, `bytes`, `level`).
  - `app-logs-2026.12.28` — **37 docs** (`level` ter-normalisasi).
- Kibana (`elk/kibana/setup.py`): **5 visualisasi** (`status`, `rpm`, `url`, `error`, `total`), dashboard **`lelangsisa`** (`LelangSisa Logs`), dan **1 alert rule** `Error log lebih dari 10 dalam 5 menit` (`enabled: True`, `status: ok`, action `server-log`).
- Bukti: `[screenshot GET /_cat/indices]` `[screenshot Kibana dashboard]` `[screenshot Kibana alert rule]`
- Kendala & solusi:
  1. Healthcheck `curl` ke port `9600` Logstash mengembalikan `Empty reply from server`; diganti cek TCP port `5044`.
  2. Autodiscover Filebeat tidak menemukan container karena memakai `co_elastic_logs/enabled`; diperbaiki menjadi `co.elastic.logs/enabled`.
  3. Filebeat tidak membaca log karena Docker Desktop memakai logging driver `local`; diatasi dengan `driver: json-file` di `docker-compose.yml`.

## 4. Alur Pipeline End-to-End
Push kode → GitHub webhook → Jenkins Multibranch Pipeline → Checkout → Build Docker → Unit Test (Pest + PCOV) → SAST SonarQube & Quality Gate → Push Registry → Ansible Deploy Staging → Health Check (3×30s) → Approval Manual → Deploy Production → Health Check & Rollback Otomatis → Metrik di Grafana & Log di Kibana.

Bukti: `[screenshot tiap tahap end-to-end]` (menunggu setup Jenkins Multibranch & GitHub webhook).

## 5. Analisis Keamanan (SonarQube)
Hasil scan SonarQube **sebelum** remediasi: Quality Gate **`ERROR`** (`critical_violations: 3`, `blocker_violations: 0`, `coverage: 73.2%`, `duplicated_lines_density: 2.0%`).
Hasil scan SonarQube **sesudah** remediasi: Quality Gate **`OK`** (`critical_violations: 0`, `blocker_violations: 0`, `coverage: 72.9%`, `duplicated_lines_density: 2.0%`, sisa temuan `0`).

| No | Temuan | Tingkat | File | Perbaikan | Bukti sebelum/sesudah |
|---|---|---|---|---|---|
| 1 | `php:S1192`: Duplikasi literal `"127.0.0.1"` sebanyak 5× | CRITICAL (`CODE_SMELL`) | `app/config/database.php:50` | Diekstrak ke variabel `$defaultLocalHost = '127.0.0.1';` | Sebelum: 1 issue CRITICAL → Sesudah: 0 |
| 2 | `php:S1192`: Duplikasi literal `"logs/laravel.log"` sebanyak 4× | CRITICAL (`CODE_SMELL`) | `app/config/logging.php:63` | Diekstrak ke variabel `$defaultLogFile = 'logs/laravel.log';` | Sebelum: 1 issue CRITICAL → Sesudah: 0 |
| 3 | `php:S1192`: Duplikasi literal `"/auctions/{auction}"` sebanyak 3× | CRITICAL (`CODE_SMELL`) | `app/routes/web.php:35` | Diekstrak ke variabel `$auctionRoute = '/auctions/{auction}';` (dengan `use ($auctionRoute)` di closure) | Sebelum: 1 issue CRITICAL → Sesudah: 0 |

## 6. Kesimpulan
- **Pelajaran:** Pentingnya menguji seluruh komponen di lingkungan target (Docker Desktop `local` log driver, label cAdvisor `id`, `TrustProxies` pada FastCGI, serta Quality Gate SonarQube yang benar-benar memblokir temuan).
- **Sebelum vs sesudah DevSecOps:** Sebelumnya build, uji, dan pemantauan dilakukan manual tanpa visibilitas terpusat. Sesudah penerapan, aplikasi berjalan dalam image Alpine ramping (`189MB`), teruji otomatis (21 test pass), lolos Quality Gate SonarQube (`0` temuan tersisa), metrik & alert aktif ke Discord, serta log terpusat di ELK.
- **Rekomendasi lanjutan:** Migrasikan `apt_repository` di `provision.yml` ke `deb822_repository`, jalankan staging/production di server terpisah dengan HTTPS/TLS, dan tambahkan pengujian DAST (OWASP ZAP) pada pipeline.

## 7. Lampiran
Repository: ____ | Video demo (opsional): ____
