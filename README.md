# wp-showcase

Six custom WordPress themes, each running as its own site in Docker.

| Site | Theme | Stack folder | Local URL | Live demo |
|---|---|---|---|---|
| Obscura — photography gallery | `presentation/gallery/theme` | `presentation` | http://localhost:8081 | https://wp-showcase-obscura.vercel.app |
| Vanta — fashion shop (WooCommerce) | `presentation/ecommerce/theme` | `presentation` | http://localhost:8082 | https://wp-showcase-vanta.vercel.app |
| Ember — open-fire restaurant | `presentation/restaurant/theme` | `presentation` | http://localhost:8084 | https://wp-showcase-ember.vercel.app |
| Afterglow — music festival | `presentation/festival/theme` | `presentation` | http://localhost:8085 | https://wp-showcase-afterglow.vercel.app |
| Popov Comics | `popov-comics/theme` | `popov-comics` | http://localhost:8083 | https://wp-showcase-popov-comics.vercel.app |
| Popov Comics v2 | `popov-comics-v2/theme` | `popov-comics-v2` | http://localhost:8093 | https://wp-showcase-popov-comics-v2.vercel.app |

## Screenshots

| | |
|---|---|
| ![Obscura](screenshots/gallery-8081.png) | ![Vanta](screenshots/shop-8082.png) |
| ![Ember](screenshots/restaurant-8084.png) | ![Afterglow](screenshots/festival-8085.png) |
| ![Popov Comics](screenshots/popov-8083.png) | ![Popov Comics v2](screenshots/popov-comics-v2-8093.png) |

## Running a stack

Each stack folder has its own `docker-compose.yml` (WordPress + MariaDB).

```bash
cd presentation        # or popov-comics, popov-comics-v2
cp .env.example .env   # then set your own passwords
docker compose up -d
```

On a fresh database, finish the WordPress install, activate the theme, and load
the demo content with the `seed.php` next to each theme, using the `./wp`
wrapper around WP-CLI (for example `./wp eval-file /project/seed.php`).

## Static snapshots (Vercel)

`static/<site>` holds a static snapshot of each site, made with
`node tools/export-static.mjs http://localhost:<port> static/<site>` while the
Docker stack is running. Each folder is the root directory of its own Vercel
project (`wp-showcase-<site>`), and every push to `main` redeploys all six.
There is no WordPress server behind the snapshots, so the shop cart, the
restaurant booking form, the festival waitlist, search and the admin do not
work there; those actions show a "no server" notice instead.
