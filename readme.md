## Report
I've chosen to use Laravel 12 with the Vue 3, TypeScript, Inertia 2, shadcn-vue Vue Starter Kit. https://laravel.com/starter-kits
I had no prior experience with Inertia and shadcn-vue but I wanted to give it a try while solving the preview task. Normally, I would choose Vue with REST API.

I've used Coinbase API with BTC / USD pair. The API is public, so there is no need to authenticate. The public API is limited to 10 requests per second.
In production I would use Websockets or setup proper throttling handling, detect HTTP 429 errors and retry the request using exponential backoff.

I've changed the DB schema to better reflect the use case. It stores the order book entries as pairs of lowest ask and highest bid in one row. 
If the DB structure was fixed I'd use a view table or caching to parse the highest/lowest pair from the DB.

The app uses Brick\Math library for math operations for better precision with decimal numbers (e.g. crypto prices)

I am currently on vacation, therefore I was only able to spend some 3 hours on this task.

There are TODO comments throughout the code.

## Requirements
- PHP 8.4
- MySQL
- Composer

## Installation

1. `composer install`
2. `php artisan app:install`
3. Fill in your database connection info into the `.env` file (`DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD`). If the installer created the .env file for you, edit it and then re-run the install command if needed.
4. rerun `php artisan app:install`
5. run the server `composer run dev` or use your favorite web server

## Usage

- Run the scheduler to start fetching Coinbase Order book data: `php artisan schedule:work`
- Open http://localhost:8000 in your browser and click the "Start fetching" button.
