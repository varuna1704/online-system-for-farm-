# Online Farm

A free library of 2,299 farm plants: when to sow them, where they grow in India and the world, and the soil, rain and warmth they need. 494 are Indian crops with states, from rice to crops of a few villages. Built with PHP 8.1+. No framework.

| India by state | A growing guide |
|---|---|
| ![States](images/screenshots/states.png) | ![Wheat](images/screenshots/wheat.png) |

## Put it online with Vercel

The library needs no database and no settings.

1. Push this folder to GitHub.
2. Open https://vercel.com/new and sign in with GitHub.
3. Import the repository and press **Deploy**. Leave every setting as it is.

In a minute or two Vercel gives you a public address that anyone can open. Each later push to GitHub updates the site. Add your own domain in the project's Settings, under Domains.

If your address asks visitors to log in to Vercel, open Settings, then Deployment Protection, and turn off Vercel Authentication.

## Turn on the fertilizer shop (optional)

Accounts, the cart and orders stay hidden until a database is connected.

1. Create a PostgreSQL database, for example at Neon or Supabase, and run `database/schema.sql` on it.
2. In Vercel, add an environment variable `DATABASE_URL` with its connection string, ending in `?sslmode=require`.
3. Redeploy. The shop and Sign in appear in the menu.

Create an account on the site, then make it a shop manager from your computer, with the same `DATABASE_URL` in a `.env` file:

    php scripts/account.php manager YOUR_USERNAME

`php scripts/account.php password USERNAME` sets a new password for anyone.

## Run it on your computer

    php -S localhost:8080 -t . api/index.php

On Windows with XAMPP, run `scripts\start_server.bat`. For the shop, first remove the `;` before `extension=pgsql` in `C:\xampp\php\php.ini`, and copy `.env.example` to `.env` with your database details.

## Add or correct a plant

Plants live in `data/plants.json`. Add an entry under `"plants"`:

    "raishan": {"n":"Raishan","h":"रायशान","s":"Digitaria cruciata","c":"mi","o":"A tiny grain grown only in the Khasi hills.","i":["ML"],"m":[4,5],"v":[9,10],"y":"s","w":"Digitaria compacta"}

`n` name, `h` Hindi name, `s` scientific name, `c` kind and `i` state codes (both listed in `includes/library.php`, or `["ALL"]`), `m` planting months, `v` harvest months, `o` note, `w` Wikipedia page for the photo. `y` is how it starts: s seed, n nursery, c cutting, t tuber, g graft or sapling, k sucker, w wild.

The 12 long guides are in `includes/content.php`. Colours and type are in `css/site.css`.

## Move from the old version

`database/schema.sql` also upgrades an existing database. Back up first. Old passwords were stored as plain text, so they no longer work: set new ones with the command above. `database/remove_old_private_data.sql` then deletes stored Aadhaar and bank details. It is optional and can't be undone.

## Sources and licences

- Growing conditions: FAO ECOCROP, taken from the copy at github.com/OpenCLIM/ecocrop. Check FAO's terms before commercial use.
- Photos and introductions: Wikipedia and Wikimedia Commons, loaded by the visitor's browser and credited on each page. 13 photos: Unsplash licence.
- Fonts: Gupter and Anek, SIL Open Font License.
