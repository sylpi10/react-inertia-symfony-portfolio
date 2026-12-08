.PHONY: help dev stop logs build deploy deploy-test remote backup sync indexnow

# Variables de déploiement (non versionnées) : SERVER_USER, SERVER_HOST, APP_PATH
ifneq (,$(wildcard .env.deploy))
include .env.deploy
export
endif

# Binaires côté serveur, surchargeables dans .env.deploy (ex. PHP=/usr/local/bin/php8.4)
PHP ?= php
COMPOSER ?= composer

ifeq ($(strip $(APP_PATH)),)
$(error APP_PATH est vide : sans lui, rsync --delete viserait tout le home du serveur)
endif

SSH = ssh $(SERVER_USER)@$(SERVER_HOST)
CONSOLE = cd ~/$(APP_PATH) && $(PHP) bin/console --env=prod --no-interaction

# Ce qui ne part jamais sur le serveur. Les fichiers exclus ne sont pas non plus
# supprimés par --delete : le .env.local et le var/ du serveur sont préservés.
RSYNC_EXCLUDES = \
	--exclude=/.git/ \
	--exclude=/.idea/ \
	--exclude=/.zed/ \
	--exclude=/node_modules/ \
	--exclude=/vendor/ \
	--exclude=/public/bundles/ \
	--exclude=/.php-cs-fixer.cache \
	--exclude=/var/ \
	--exclude=/tests/ \
	--exclude=/.env.local \
	--exclude=/.env.*.local \
	--exclude=/.env.deploy \
	--exclude=/.phpunit.cache/ \
	--exclude=/tmp/ \
	--exclude=/phpunit.xml \
	$(RSYNC_PROTECT)

# Images uploadées depuis l'admin : elles n'existent que sur le serveur, --delete
# ne doit pas les effacer. Les images locales continuent d'être envoyées.
RSYNC_PROTECT = \
	--filter='P /public/images/projects/**'

help:
	@echo "make dev          serveur Symfony + Vite + SSR en arrière-plan (workers de .symfony.local.yaml)"
	@echo "make stop         arrête le serveur et ses workers"
	@echo "make logs         suit les logs du serveur, de Vite et du SSR"
	@echo "make build        build Vite client + SSR (public/build, bootstrap/ssr)"
	@echo "make deploy-test  build + rsync --dry-run : affiche ce qui partirait"
	@echo "make backup       dump gzippé de la base de prod dans ~/backups/portfolio/ (serveur)"
	@echo "make deploy       test + build + backup + rsync + composer install + cache + migrations"
	@echo "make indexnow     signale les pages du sitemap à IndexNow (Bing, Yandex…) depuis le serveur"

# dev local : les workers (Vite, SSR) sont déclarés dans .symfony.local.yaml
dev:
	symfony server:start -d
	@symfony server:status

stop:
	symfony server:stop

logs:
	symfony server:log

build:
	npm ci
	npm run build

test:
	php bin/phpunit
	npx vitest run

# RSYNC_DRY=--dry-run pour voir ce qui partirait sans rien envoyer
sync:
	rsync -av --itemize-changes --delete $(RSYNC_DRY) $(RSYNC_EXCLUDES) \
		./ $(SERVER_USER)@$(SERVER_HOST):~/$(APP_PATH)

deploy-test: test build
	$(MAKE) sync RSYNC_DRY=--dry-run

deploy: test build
	# le backup passe avant le rsync : s'il échoue, le déploiement s'arrête
	$(MAKE) backup
	$(MAKE) sync
	$(MAKE) remote


# Dump gzippé de la base de prod dans ~/backups/portfolio/ sur le serveur (15 derniers conservés).
# Le script est envoyé par ssh : rien à installer côté serveur.
backup:
	$(SSH) 'PHP=$(PHP) bash -s' -- "$(APP_PATH)" 15 portfolio < scripts/db-backup.sh

remote:
	$(SSH) 'cd ~/$(APP_PATH) && APP_ENV=prod $(COMPOSER) install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction'
	$(SSH) '$(CONSOLE) doctrine:migrations:migrate --allow-no-migration'
	$(SSH) '$(CONSOLE) cache:clear'
	# redémarre l'app Node SSR (Passenger) si elle est configurée dans cPanel
	$(SSH) 'mkdir -p ~/$(APP_PATH)/tmp && touch ~/$(APP_PATH)/tmp/restart.txt'

# à lancer à la main quand des pages ont changé (pas à chaque déploiement) ;
# lancé depuis le serveur : l'URL du fichier de clé doit être celle du domaine de prod
indexnow:
	$(SSH) '$(CONSOLE) app:indexnow:submit'
