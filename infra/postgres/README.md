# purlstudios-pg — self-hosted Postgres on Fly

Replaced Fly Managed Postgres (`purlstudios-db`, $38/mo) on 2026-10-10.
Cost: ~$6/mo (shared-cpu-1x 1 GB machine + 3 GB volume).

| | |
|---|---|
| App | `purlstudios-pg` (region `ams`, one machine, one volume `pg_data`) |
| Version | PostgreSQL 16 (`postgres:16-bookworm`) + WAL-G |
| Address | `purlstudios-pg.internal:5432` — private network only, **no public IP** |
| App login | role `purlstudios`, database `purlstudios_production` (password = Fly secret `APP_DB_PASSWORD`, also set as `DB_PASSWORD` on web/reverb/worker) |
| Admin | role `postgres` (Fly secret `POSTGRES_PASSWORD`); easiest: `fly ssh console -a purlstudios-pg -C "gosu postgres psql -d purlstudios_production"` |

Deploy (manual on purpose — not in CI): `flyctl deploy --config infra/postgres/fly.toml --remote-only --depot=false`
A deploy restarts Postgres (~2 s of errors on the site). Do it at a quiet time.

## Backups — four independent layers

| Layer | What | Frequency | Kept | Where |
|---|---|---|---|---|
| 1. WAL archiving (WAL-G) | every change, point-in-time | continuous, forced at least every 60 s | 7 days | R2 `purlstudios-production/_db-backups/wal-g/wal_005/` |
| 2. Base backup (WAL-G) | full physical copy | daily 02:30 UTC | 7 newest | R2 `.../wal-g/basebackups_005/` |
| 3. Logical dump (`pg_dump -Fc`) | portable copy, test-restored every night | daily 02:30 UTC | ~31 days (one slot per day of month) | R2 `.../wal-g/dumps/purlstudios_production-dayDD.pgdump` |
| 4. Fly volume snapshot | whole disk | daily (Fly) | 14 days | Fly (`fly volumes snapshots list <vol-id>`) |

Worst-case data loss with layers 1+2: about **1 minute**.

**Alerts** go to `ALERT_EMAIL` (fly.toml, currently info@purlstudios.com) via Resend when:
the nightly backup or its restore test fails, WAL archiving is failing, the last good full backup is older than 36 h, or the server ever restores itself from R2.

Check status any time:
```
fly ssh console -a purlstudios-pg -C "gosu postgres sh -c 'wal-g backup-list; tail -5 /data/state/backup.log; psql -c \"select * from pg_stat_archiver\"'"
```
Run a restore drill (rebuilds a scratch copy from R2 only, compares with live, deletes it — safe on production):
```
fly ssh console -a purlstudios-pg -C "gosu postgres pg-restore-drill"
```
Run a backup right now: `fly ssh console -a purlstudios-pg -C "gosu postgres pg-backup"`

## What happens when things break

**Postgres or the machine crashes** — Fly restarts it automatically (`[[restart]] policy = "always"`). Nothing to do.

**The server/host or the volume is lost** (the one case Managed Postgres would have handled for you; expect ~5–15 min downtime):
```
fly machine list -a purlstudios-pg                      # note the broken machine id
fly machine destroy <machine-id> -a purlstudios-pg --force
fly deploy --config infra/postgres/fly.toml --remote-only --depot=false
```
The deploy creates a new empty volume; because `RESTORE_FROM_R2 = "1"`, the server
rebuilds itself from the latest R2 base backup + WAL (tested 2026-10-10: ~10 s for this
database), promotes, and emails an alert. The apps reconnect on their own — same hostname.
Afterwards delete the old volume: `fly volumes list -a purlstudios-pg`, `fly volumes destroy <old-vol-id>`.

**Need data as of an earlier time** (bad deploy, accidental delete) — restore a dump into a scratch database and copy what you need:
```
fly ssh console -a purlstudios-pg
gosu postgres sh
wal-g st get dumps/purlstudios_production-day09.pgdump /data/state/old.pgdump --no-decompress --no-decrypt
createdb old_copy && pg_restore --no-owner --no-acl -d old_copy /data/state/old.pgdump
```
(For exact point-in-time recovery to a timestamp, use `wal-g backup-fetch` + `recovery_target_time`; see pg-restore-drill for the pattern.)

## Rollback to Managed Postgres (only while `purlstudios-db` still exists)
The old cluster is untouched and still holds the data as of the 2026-10-10 10:44 UTC cutover.
1. Maintenance on (`php artisan down` on each web machine), stop the worker.
2. Copy current data back: on purlstudios-pg, `pg_dump -Fc -d purlstudios_production` and `pg_restore --clean --no-owner --no-acl -d "$SOURCE_DATABASE_URL"`.
3. Put the old `DATABASE_URL` / `DB_*` values back on web, reverb, worker (`SOURCE_DATABASE_URL` secret on purlstudios-pg holds the old URL).

## Files
- `fly.toml` — machine, volume (auto-extends 3→20 GB), env
- `Dockerfile` — postgres:16 + WAL-G
- `bin/pg-start` — entrypoint: auto-restore on empty volume, scheduler, Postgres settings
- `bin/pg-scheduler`, `bin/pg-backup`, `bin/pg-check`, `bin/pg-alert` — nightly backup, health checks, email alerts
- `bin/pg-import` — the copy+verify used for the migration (exact row counts and sequences)
- `bin/pg-restore-drill` — restore-from-R2 drill
- `initdb/10-app-role.sh` — creates the `purlstudios` role on first boot
