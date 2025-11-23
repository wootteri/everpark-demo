# Everpark demo site



Build process: https://developer.wordpress.org/themes/advanced-topics/build-process/#installing-the-wordpress-scripts-package

Requires Docker compose 2


## 2. Setup

#### Download & Extract

1. Download or clone this repository
2. generate .env in root `echo "SITE=everpark" > .env`
3. Run `docker-compose up`, app is running

docker-compose.yml might have to be overridden on Linux with
docker-compose.override.yml:
```
services:
   wordpress:
      network_mode: "bridge"
```

Additional information about the container and setup at https://github.com/Seravo/wordpress

### 2.2 Developer setup

1. SSH into the container
1. Navigate to `/data/wordpress/htdocs/wp-content/themes/everpark`
2. Run `npm install` (fetches all node packages for build tools).


### 2.3 Work session setup

1. Open terminal and navigate to `/data/wordpress/htdocs/wp-content/themes/everpark`
2. Run `npm run start` to activate build process in background.
3. To quit press `ctrl` + `c`
4. Run `npm run build` to builds production ready assets.


### 2.4 Composer autoload

1. Open terminal and navigate to `/data/wordpress/htdocs/wp-content/themes/everpark`
2. Run `composer install` to install PHP dependencies
3. Run `composer dump-autoload` to generate the autoloader files

The autoloader will automatically include any PHP classes in the `src/` directory following PSR-4 standards.

