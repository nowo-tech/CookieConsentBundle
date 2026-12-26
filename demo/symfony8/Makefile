# Prefer Compose V2 plugin (GitHub Actions / modern Docker Desktop); fall back to docker-compose V1 (REQ-MAKE-010).
# Always invoke via $(call dc,...) so Make routes through the shell — direct execve of the WSL
# Docker Desktop CLI symlink fails with "Permission denied" (EACCES).
COMPOSE_BIN := $(shell docker compose version >/dev/null 2>&1 && echo "docker compose" || echo "docker-compose")
dc = $(SHELL) -c '$(COMPOSE_BIN) $(1)'

.PHONY: help up down build install shell logs test test-coverage cache-clear update-bundle ensure-up restart setup-db setup-test-db composer-install test-e2e demo-screenshots

BUNDLE_ROOT := $(abspath $(dir $(lastword $(MAKEFILE_LIST)))/../..)
export DOCKER_CONFIG := $(BUNDLE_ROOT)/.docker
SERVICE_PHP := php

help:
	@echo "Symfony 8 Demo - Cookie Consent Bundle"
	@echo ""
	@echo "  make up             Start containers"
	@echo "  make down           Stop containers"
	@echo "  make restart        Restart containers"
	@echo "  make build          Build images (no cache)"
	@echo "  make install        Install dependencies"
	@echo "  make setup-db       Run Doctrine migrations"
	@echo "  make shell          Open shell in PHP container"
	@echo "  make test           Run tests"
	@echo "  make update-bundle  Refresh bundle autoload and cache"
	@echo "  make test-e2e       Playwright e2e (REQ-DEMO-013)"
	@echo "  make demo-screenshots  Refresh docs/images/demo/*.webp"

composer-install:
	@echo "Installing Composer dependencies (ephemeral container)..."
	@$(call dc,run --rm --no-deps --entrypoint "" -e COMPOSER_MEMORY_LIMIT=-1 php composer install --no-interaction --no-scripts)

# REQ-DEMO-005: canonical up — Waiting…, Installing…, Demo started at: from PORT
up:
	@if [ ! -f .env ]; then cp .env.example .env 2>/dev/null || true; fi
	@$(MAKE) composer-install
	@$(call dc,up -d)
	@echo "Waiting for FrankenPHP to stay up..."
	@ok=0; \
	for i in 1 2 3 4 5 6 7 8 9 10 11 12 13 14 15 16 17 18 19 20 21 22 23 24 25 26 27 28 29 30; do \
		if $(call dc,exec -T php true) >/dev/null 2>&1; then ok=1; break; fi; \
		sleep 2; \
	done; \
	if [ "$$ok" != "1" ]; then \
		echo "Demo php container failed to stay up. Recent logs:"; \
		$(call dc,logs --tail=100 php) || true; \
		exit 1; \
	fi
	@$(MAKE) setup-db
	@$(call dc,exec -T php php bin/console assets:install public --no-interaction)
	@PORT=$$(grep "^PORT=" .env 2>/dev/null | cut -d= -f2 | tr -d '\r'); \
	[ -z "$$PORT" ] && PORT=$$(grep "^PORT=" .env.example 2>/dev/null | cut -d= -f2 | tr -d '\r'); \
	echo "Demo started at: http://localhost:$$PORT"

down:
	@$(call dc,down)

restart: ensure-up
	@$(call dc,restart)

build:
	@$(call dc,build --no-cache)

ensure-up:
	@if ! $(call dc,exec -T php true) >/dev/null 2>&1; then \
		echo "Starting container..."; \
		$(call dc,up -d); \
		sleep 3; \
	fi

install: ensure-up
	@$(call dc,exec -T -e COMPOSER_MEMORY_LIMIT=-1 php composer install --no-interaction)

setup-db: ensure-up
	@echo "Waiting for MySQL from PHP container..."
	@i=0; \
	while [ $$i -lt 60 ]; do \
		if $(call dc,exec -T php php bin/console doctrine:database:create --if-not-exists) >/dev/null 2>&1; then \
			break; \
		fi; \
		i=$$((i+1)); \
		sleep 2; \
	done; \
	if [ $$i -ge 60 ]; then \
		echo "MySQL not reachable from demo PHP container"; \
		$(call dc,logs --tail=50 db php) || true; \
		exit 1; \
	fi
	@$(call dc,exec -T php php bin/console doctrine:schema:update --force --no-interaction)
	@$(call dc,exec -T php php bin/console demo:seed-cookie-consent-config --if-empty --apply-playground)
	@$(call dc,exec -T php php bin/console demo:seed-cookie-definitions)

shell: ensure-up
	@$(call dc,exec php sh)

logs:
	@$(call dc,logs -f)

# 2.2.1: PHPUnit drops and recreates the schema of its own database (app_test, .env.test), never the `app` database
# the demo and the e2e use, so the run order of `make test` and `make test-e2e` no longer matters.
setup-test-db: setup-db
	@$(call dc,exec -T -e APP_ENV=test php php bin/console doctrine:database:create --if-not-exists --env=test)

# REQ-DEMO-007: sync mounted bundle before tests
test: ensure-up update-bundle setup-test-db
	@$(call dc,exec -e APP_ENV=test php composer test)

test-coverage: ensure-up setup-test-db
	@$(call dc,exec -e APP_ENV=test php composer test-coverage)

cache-clear: ensure-up
	@$(call dc,exec php php bin/console cache:clear)

update-bundle: ensure-up
	@$(call dc,exec php composer dump-autoload --optimize)
	@$(call dc,exec php php bin/console cache:clear --env=dev --no-warmup) || true
	@echo "Bundle updated. Reload the page in the browser."
	@echo "  make test-e2e       Playwright e2e (REQ-DEMO-013)"
	@echo "  make demo-screenshots  Refresh docs/images/demo/*.webp"

# REQ-MAKE-008: update-deps (REQ-MAKE-008)
# Optional: monorepo helper absent on standalone GitHub Actions checkout (REQ-MAKE-009).
-include $(BUNDLE_ROOT)/../.scripts/Makefile.demo-update-deps.mk

# Paste into demo/symfony8/Makefile (REQ-DEMO-013). Uses official Playwright image.
PLAYWRIGHT_IMAGE ?= mcr.microsoft.com/playwright:v1.63.0-jammy

test-e2e: ensure-up
	@mkdir -p e2e/node_modules
	@PORT=$$(grep -E '^PORT=' .env 2>/dev/null | cut -d= -f2); PORT=$${PORT:-8014}; \
	docker run --rm --network host \
		-v "$(CURDIR)/e2e:/e2e" -w /e2e \
		-e DEMO_BASE_URL=http://127.0.0.1:$$PORT \
		$(PLAYWRIGHT_IMAGE) \
		bash -lc 'npm install --no-fund --no-audit && npx playwright test --project=chromium --project=prominence-webkit'

demo-screenshots: ensure-up
	@mkdir -p ../../docs/images/demo e2e/node_modules
	@PORT=$$(grep -E '^PORT=' .env 2>/dev/null | cut -d= -f2); PORT=$${PORT:-8014}; \
	docker run --rm --network host \
		-v "$(CURDIR)/e2e:/e2e" \
		-v "$(CURDIR)/../../docs/images/demo:/screenshots" \
		-w /e2e \
		-e DEMO_BASE_URL=http://127.0.0.1:$$PORT \
		-e SCREENSHOT_DIR=/screenshots \
		$(PLAYWRIGHT_IMAGE) \
		bash -lc 'npm install --no-fund --no-audit && npx playwright test --project=screenshots && node scripts/to-webp.mjs /screenshots'
	@echo "Screenshots written under docs/images/demo/ (WebP)"

