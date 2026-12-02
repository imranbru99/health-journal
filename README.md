# Bodyline

Bodyline is a private note about how the body felt, a symptom, and a date.

![List of Health Journal records in Bodyline](docs/screenshots/list.svg)

![New Health form in Bodyline](docs/screenshots/form.svg)

![Pocket view of Bodyline](docs/screenshots/pocket.svg)

Bodyline is the Health Journal for a person in Kampala. The only working list in the admin is **Health**. Records live in `health_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Bodyline when they need date written down before the day moves on. Bodyline is a private note about how the body felt, a symptom, and a date. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Health, and add a row. Each row is one health journal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Bodyline screens, not a shared mock. The list shows saved rows. The form shows a new health entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Symptom, How it felt, Private.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Symptom | `symptom` | string | free value |
| How it felt | `felt` | text | free value |
| Private | `private` | bool | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Bodyline. On the Health screen it is not optional decoration. Example: 2026-12-02.
- **Symptom** (`symptom`) is the string a person fills when they are working in Bodyline. On the Health screen it is not optional decoration. Example: Symptom 1.
- **How it felt** (`felt`) is the text a person fills when they are working in Bodyline. On the Health screen it is not optional decoration. Example: Notes for how it felt on record 1..
- **Private** (`private`) is the bool a person fills when they are working in Bodyline. On the Health screen it is not optional decoration. Example: yes.

## A worked week

| Date | Symptom | How it felt | Private |
| --- | --- | --- | --- |
| 2026-12-02 | Symptom 1 | Notes for how it felt on record 1. | yes |
| 2026-12-03 | Symptom 2 | Notes for how it felt on record 2. | no |
| 2026-12-04 | Symptom 3 | Notes for how it felt on record 3. | yes |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many health rows exist.
3. Open **Health**.
4. Create a row. Start with **Date**.
5. Fill Symptom, How it felt, Private.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Bodyline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on health journal.

## Road ahead

- Export the `health_notes` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Symptom** falls due.
- Let two people share one Bodyline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open health rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

