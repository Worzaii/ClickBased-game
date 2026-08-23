# Clickbased mafiagame
_It's still in beta and not ready for production environments._

Questions can be asked by making a new issue here: https://github.com/Worzaii/Mafiaspill/issues/new
 
The person making the design is no longer possible to find as the Facebook Page no longer exists, but he was known as **Evjand Design**.

## Notes from the maker
This game was started on in the early 2011 when I began learning PHP. Since then, I've been programming on and off as I felt like it, making it into my hobby when I had nothing else to do.

## Prerequisites

- [Docker](https://www.docker.com/)
- [PHP Compose](https://getcomposer.org/)
- Git

## To get started

First you need the project locally, start with:

```bash
git clone https://github.com/Worzaii/ClickBased-game.git
```

Then you need to install dependencies with PHP Compose, if you haven't installed it, check out [PHP Composer](https://getcomposer.org/doc/00-intro.md).

Then make sure you're cd'd in the right directory:

```bash
cd ClickBased-game
```

Finally, install dependencies with:

```bash
composer install
```

After installing this, it's time to run up the containers:

```bash
docker compose up -d
```

To create your admin account, go into the container and run the following commands:

```bash
docker container exec -it clickbased_game-php-1 /bin/bash
 ./setup/setup.php
```

Then follow the instructions. Afterwards, you can log in by going to:

http://localhost:27000/

## Updates

## 23.08.2026

I fixed the database initiation for MySQL and updated dependencies to the latest versions. Some more translations have been applied to the login and registering.

### 29.10.2025

I managed to containerize and prepare the project for Docker so it can launch without error. It now also accepts mail on a dev-environment with MailHog.

### 30.03.2025

It's been five years and the code hasn't been maintained at all. There's some minor adjustments to protocol (http/https) handling for offline coding. Removed some unused code and comments. More will be done possibly.
Todo: Fix biltyveri.php and look through all scripts for a possible complete overhaul.

### 07.03.2020

Slowly but surely making scripts that will help with the setup of the game instead of having to do a lot of manual work to get things running on new systems.

### 09.01.2020
Setting up PDO to replace MySQLi methods and to secure the script further.
