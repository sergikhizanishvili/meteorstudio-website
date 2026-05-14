# TES WEBSITE
Application is build using [Wordplate](https://wordpress.org/support/article/must-use-plugins/)

## Installation
To install the application, you need to have least PHP 8.1 and MySQL 8.0 installed. Application utilizes [Composer](https://getcomposer.org/) to manage its dependencies. So, before using WordPlate, make sure you have **Composer** installed on your machine.

Install Application by issuing the Composer `install` command in your terminal:

```sh
composer install
```

Rename '.env.example' file to '.env' and update the database credentials in the `.env` file:

```
DB_NAME=database
DB_USER=username
DB_PASSWORD=password
```

The next thing you should do is adding salt keys to your environment file. Typically, these strings should be 64 characters long. The keys can be set in the `.env` environment file. **If the salt keys isn't set, your user sessions and other encrypted data will not be secure.** [visit our salt key generator](https://vinkla.github.io/salts/) and copy the randomly generated keys to your `.env` file.

```
AUTH_KEY=
SECURE_AUTH_KEY=
LOGGED_IN_KEY=
NONCE_KEY=
AUTH_SALT=
SECURE_AUTH_SALT=
LOGGED_IN_SALT=
NONCE_SALT=
```

Then add the required environment variables for APIs and misc:

```
API_URL=
API_SECRET=
```

Then add the SMTP environment variables to your .env file:

```
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME=
MAIL_HOST=
MAIL_PASSWORD=
MAIL_PORT=
MAIL_USERNAME=
```

Serve your application using the [built-in web server in PHP](https://www.php.net/manual/en/features.commandline.webserver.php) (or your server of choice) from the `public` directory:

```sh
php -S 127.0.0.1:8000 -t public/
```

Visit your application in the browser:
- [`http://127.0.0.1:8000/`](http://127.0.0.1:8000/) - Your website.
- [`http://127.0.0.1:8000/wordpress/wp-admin`](http://127.0.0.1:8000/wordpress/wp-admin) - The administration dashboard.

## Public Directory
After installing Application, you should configure your web server's document / web root to be the `public` directory. The `index.php` in this directory serves as the front controller for all HTTP requests entering your application.

## Vite.js
[Vite](https://vitejs.dev/) is a build tool which is used in the application.

```sh
# Watch changes...
npm run watch

# Build for production...
npm run build
```

## License
Intellectual property rights, and copyright, reserved by TES Club as allowed by law include, but are not limited to, the working concept, function, and behavior of this software, the logical code structure and expression as written.