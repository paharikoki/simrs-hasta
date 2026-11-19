.PHONY: help up start down reset logs ps shell db api socket install

# Help target
help:
	@echo "Available targets:"
	@echo "  make up          Build and start all services (docker compose up -d --build)"
	@echo "  make start       Start services without rebuilding (docker compose up -d)"
	@echo "  make down        Stop and remove containers (docker compose down)"
	@echo "  make reset       Remove volumes and restart (down -v then up -d)"
	@echo "  make logs        Follow logs of db and app containers"
	@echo "  make ps          Show container status"
	@echo "  make shell       Open a shell in the app container"
	@echo "  make db          Open MySQL client in the db container"
	@echo "  make api         Run antrean-api in development mode"
	@echo "  make socket      Run socketantrean in development mode"
	@echo "  make install     Install Node.js dependencies for subprojects"

# Docker Compose base command
DC = docker compose --env-file .env.docker

up:
	$(DC) up -d --build

start:
	$(DC) up -d

down:
	$(DC) down

reset:
	$(DC) down -v
	$(DC) up -d

logs:
	$(DC) logs -f db app

ps:
	$(DC) ps

shell:
	$(DC) exec app bash

db:
	$(DC) exec db mysql -usimrs -psimrs

api:
	npm --prefix antrean-api run dev

socket:
	npm --prefix socketantrean run dev

install:
	npm --prefix antrean-api install
	npm --prefix socketantrean install
	npm --prefix socketuser install