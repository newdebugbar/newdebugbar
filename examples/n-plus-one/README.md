# Reproduce an N+1 query in Laravel

This example shows the same 20 books and authors on two pages. Open **Queries** in the New Debug Bar to see 21 SQL queries before eager loading and 2 after.

Start from an empty directory with PHP 8.5, the SQLite PDO extension, Git, and Composer. These commands create a fresh Laravel app and populate its local SQLite database.

```sh
git clone --depth 1 https://github.com/newdebugbar/newdebugbar.git
composer create-project laravel/laravel n-plus-one-demo 13.11.0
cd n-plus-one-demo
composer require laravel/framework:13.45.0
composer require --dev newdebugbar/newdebugbar:dev-main#929d0c8158b35456214091a9b2e9c54a77bf781c

for directory in app database resources routes; do
  cp -R "../newdebugbar/examples/n-plus-one/$directory/." "$directory/"
done

php artisan migrate --seed
SESSION_DRIVER=file CACHE_STORE=array php artisan serve --host=127.0.0.1
```

- [Before eager loading](http://127.0.0.1:8000/books/before) makes one query for the books and one per author.
- [After eager loading](http://127.0.0.1:8000/books/after) makes one query for the books and one for all their authors.

To inspect the same requests from a coding agent, connect the [local New Debug Bar MCP server](https://newdebugbar.com/docs/mcp) from `n-plus-one-demo`. Get the profile ID from the page response's `X-NewDebugBar-Profile` header in DevTools. Call `get-debug-findings` with that ID, then call `inspect-debug-queries` with `filter` set to `repeated` for the first request.

## What the query inspector showed

![Before eager loading, 21 SQL queries with 20 runs of the author query](before.jpg)

![After eager loading, 2 SQL queries with one query for all the authors](after.jpg)
