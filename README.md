# Smartphone Comparer

A PHP web application for browsing, comparing, and reviewing smartphones. Users can create an account, browse phone specifications, leave ratings and reviews, and view phones ranked by recommendation score.

Built as a university web development coursework project.

---

## Features

- **Phone listings** — Browse all phones with images and key specs on the home page
- **Detailed view** — Full specification table for each phone with user reviews
- **Ranking page** — Phones sorted by recommendation score
- **User accounts** — Register, log in, and manage a profile with a saved favourite phone
- **Reviews** — Authenticated users can submit a rating (1–10) and written comment on any phone

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 7+ |
| Frontend | Bootstrap 3, jQuery 2 |
| Data storage | JSON files |
| Server | Apache (tested with UniServerZ) |

## Notes

- Data is persisted to JSON files rather than a database, keeping the project self-contained with no external dependencies.
