# Wispr blog archetype

A small publishing app on `wispr/database`: one table, one repository, two pages.

- `GET /posts` lists published posts, newest first, escaped with `e()`.
- `GET /posts/{slug}` shows one post, or a 404 `E_POST_NOT_FOUND`.
- `db:migrate` applies `migrations/*.php`; development boots do it automatically.

    php8.6 apps/blog/bin/wispr map
    php8.6 apps/blog/bin/wispr db:migrate
    php8.6 apps/blog/bin/wispr serve 127.0.0.1:8082

The SQLite file is `var/app.sqlite` and is created on demand; delete it to
start over. `APP_ENV=dev` runs pending migrations at boot, any other value
leaves them explicit. There is no session or CSRF yet because there is no form
— add both at the front controller when the first one appears.

Install it as a project, or copy the folder inside the Wispr repository:

    composer create-project wispr/blog my-blog --stability=alpha

The kernel CLI wraps that call: `wispr new blog my-blog`. Then replace
`app/Blog/` with your feature.
