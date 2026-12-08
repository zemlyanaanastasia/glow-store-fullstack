# Products API

The API uses PHP with PDO SQLite and serves the products stored in `database.sqlite`.

From the project root, initialize (or reset and repopulate) the database:

```bash
php backend/init_db.php
```

Start the local PHP development server from the project root:

```bash
php -S localhost:8000 -t backend
```

The products endpoint is available at `http://localhost:8000/api/products.php`. It accepts `GET` requests and CORS preflight `OPTIONS` requests.
