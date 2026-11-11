COMPOSE	= docker compose
URL		= http://localhost:8080

.PHONY: all up build down stop start restart logs ps db css mock re clean fclean check-env

all: up

check-env:
	@test -f .env || (echo "Missing .env: run 'cp .env.example .env' and fill it in." && exit 1)

## Build the images and start every container in the background
up: check-env
	$(COMPOSE) up -d --build
	@echo "Camagru is running on $(URL)"

## Build the images without starting them
build: check-env
	$(COMPOSE) build

## Stop and remove the containers (data is kept)
down:
	$(COMPOSE) down

## Pause / resume the containers without removing them
stop:
	$(COMPOSE) stop

start: check-env
	$(COMPOSE) start

restart: down up

## Follow the logs of every container
logs:
	$(COMPOSE) logs -f

ps:
	$(COMPOSE) ps

## Open a MariaDB shell (e.g. to check the password hashes)
db:
	docker exec -it database sh -c 'mariadb -u"$$MYSQL_USER" -p"$$MYSQL_PASSWORD" "$$MYSQL_DATABASE"'

## Rebuild the Tailwind stylesheet (dev only, the output is committed)
css:
	npx @tailwindcss/cli -i src/public/css/input.css -o src/public/css/output.css

## Regenerate the mock pictures (to use real photos, put src/mock/sources/<name>.jpg first)
mock:
	docker exec backend php /var/www/html/mock/generate.php

## Remove the containers and the database volume (fresh install)
clean:
	$(COMPOSE) down -v

## Same as clean + remove the built images and the uploaded pictures
fclean: clean
	$(COMPOSE) down -v --rmi all
	find src/public/uploads/pictures -type f ! -name .gitkeep -delete

re: fclean up
