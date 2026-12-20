# Laravel E-Commerce Application

## Requirements

Please ensure the following are installed:

* Docker Desktop
* Node.js 22+ and npm

## Setup

Run the following commands in the ROOT FOLDER of this project to get the project up and running:

1. `docker compose up -d --build site` : this builds and runs the necessary containers.
2. `docker compose run --rm composer install` : this installs the PHP packages (into `src/vendor`) required for the laravel project.
3. `docker compose run --rm artisan migrate` : this creates the database and database tables.
4. `docker compose run --rm artisan db:seed` : this seeds the database with dummy data.

On older Linux setups, use `docker-compose`.

When the above steps have been completed, you should be able to access the web application via http://localhost/ in a browser.

## How to run Cypress e2e tests

### Prerequisites

Install Node.js 22 or newer. The project uses Cypress 16, installed from the root `package.json`.

### How to run the tests

Install the test dependencies from the root directory:

`npm install`

Then run the tests from the root directory:

`npm test`

You can also run `npx cypress run` directly.
