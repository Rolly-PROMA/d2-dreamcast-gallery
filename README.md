# D2 Dreamcast Photo Gallery

🌐 [Wersja polska](README.pl.md)

An amateur web tool for extracting and archiving photos saved in **VMS/VMI** files from the VMU memory card of **D2** for the SEGA Dreamcast (Kenji Eno / WARP, 1999). A PROMA Studio / SEGA-SKY project.

🔗 Original release: [segasky.itch.io/d2-save-file-photo-gallery](https://segasky.itch.io/d2-save-file-photo-gallery)

![Photo archive screenshot](docs/screenshot.png)

## What it does

D2 is a cult survival-horror RPG in which the player can take photos with an in-game camera. Those photos are saved as a JPEG image embedded inside a **VMS** save file, while the **VMI** file (the VMU index) carries the related metadata. This application:

- accepts an uploaded `.vms` file (and optionally a matching `.vmi` file),
- scans the raw VMS bytes for the JPEG header and footer (`FFD8` … `FFD9`) and cuts out the embedded image,
- parses the VMI file (description, creation date) when available, or automatically matches one by filename,
- saves the photo along with a thumbnail (GD) and its metadata into a simple JSON "database" (`gallery_data.json`),
- displays a public archive: filtering by user, likes (tracked by IP), a Gravatar avatar, a PL/EN language switch,
- works without an emulator — the whole extraction happens server-side in PHP.

## Tech stack

- **PHP** (the `DreamcastGallery` class in `index.php`) — upload handling, VMS/VMI parsing, thumbnails (GD extension), and a simple JSON-file "database"
- Vanilla **JS** (lightbox/modal for enlarging photos, preview before upload)
- A single static **CSS** stylesheet (a retro/horror theme matching the game's atmosphere)
- PL/EN translations built into a PHP array (`?lang=en` / `?lang=pl`)

## Repository layout

```
.
├── index.php           # the whole application: logic + view
├── gallery_data.json   # the archive "database" — this repo ships with SAMPLE data only
├── uploads/             # where raw uploaded .vms/.vmi files land (empty in the repo)
├── gallery/             # where extracted photos + thumbnails land (empty in the repo)
└── LICENSE
```

> **Note:** in the original `.zip` archive, `index.html` was a byte-for-byte identical copy of the PHP file (likely an accidental backup) — it was left out of this repo to avoid two copies of the same code drifting apart.

## Running locally

Requirements: PHP 7+ with the **GD** extension (for generating thumbnails).

```bash
php -S localhost:8000
```

Then open `http://localhost:8000/index.php`. The `uploads/` and `gallery/` directories must be writable by the server (the app creates them itself if they don't exist).

## Known limitations / ideas for improvement

- The database is a flat JSON file — with a larger number of entries, SQLite would be worth considering.
- Uploads aren't moderated or scanned for malicious content beyond checking the file extension.
- Likes are counted by IP address — they aren't persistent across a user's address changes.

## Data in `gallery_data.json`

The original database file contains information from people who used the live archive. **None of that made it into this repository** — `gallery_data.json` ships with a single fictional sample entry showing the data structure. If you deploy this app on your own server, this file will start filling up with real submissions and shouldn't be publicly committed with real data.

## License

MIT — see [LICENSE](LICENSE).
