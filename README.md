# Sandhyabell

Sandhyabell records the sandhya you kept, the ghat or home where you stood, and whether the lamp was lit.

![List in Sandhyabell](docs/screenshots/list.svg)

![Form in Sandhyabell](docs/screenshots/form.svg)

![Pocket view of Sandhyabell](docs/screenshots/pocket.svg)

Sandhyabell is a Hinduism desk for **Hindu Prayer Reminder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sandhya** and **Families**.

## The practice

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Sandhyabell, that week is not a banner. You open **Sandhya** and write **Prayer** while the date is still true. Sandhyabell records the sandhya you kept, the ghat or home where you stood, and whether the lamp was lit.

## Visuals

The three pictures are this product. The list shows saved sandhya rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Prayer | `prayer_name` | string | written by the steward |
| Kept | `kept_on` | date | written by the steward |
| Place | `place_name` | string | written by the steward |
| Lamp lit | `lamp_lit` | bool | written by the steward |
| Watch | `watch` | select | dawn, noon, dusk |
| Minutes | `minutes` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Prayer.** On the Sandhya form this is the string a steward fills for Sandhyabell. A saved example from the seeder looks like: Prayer 1.

**Kept.** On the Sandhya form this is the date a steward fills for Sandhyabell. A saved example from the seeder looks like: 2026-12-02.

**Place.** On the Sandhya form this is the string a steward fills for Sandhyabell. A saved example from the seeder looks like: Place 1.

**Lamp lit.** On the Sandhya form this is the bool a steward fills for Sandhyabell. A saved example from the seeder looks like: yes.

**Watch.** On the Sandhya form this is the select a steward fills for Sandhyabell. A saved example from the seeder looks like: dawn.

**Minutes.** On the Sandhya form this is the int a steward fills for Sandhyabell. A saved example from the seeder looks like: 3.

**Note.** On the Sandhya form this is the text a steward fills for Sandhyabell. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Prayer | Kept | Place | Lamp lit | Watch | Minutes | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Prayer 1 | 2026-12-02 | Place 1 | yes | dawn | 3 | Notes for note on record 1. |
| Prayer 2 | 2026-12-03 | Place 2 | no | noon | 7 | Notes for note on record 2. |
| Prayer 3 | 2026-12-04 | Place 3 | yes | dusk | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Sandhya can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sandhya rows and families.
3. Open **Sandhya**. Edit a seeded row or create one.
4. Fill Prayer, Kept, Place, Lamp lit, Watch, Minutes, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Sandhyabell does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `sandhya_bells` when a household asks for its own copy.
- Remind stewards the day before a dated **Kept** falls due.
- Let two people edit the same Sandhyabell row without overwriting each other’s last note.
- Keep a weekly digest that lists open sandhya rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

