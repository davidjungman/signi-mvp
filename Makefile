DOCKER_PHP = docker-compose exec php

stan:
	$(DOCKER_PHP) vendor/bin/phpstan analyse --configuration=phpstan.neon --ansi --error-format=compact --verbose --memory-limit=1G
fix:
	$(DOCKER_PHP) vendor/bin/ecs check --ansi --fix
test:
	$(DOCKER_PHP) bin/console doctrine:database:create --if-not-exists --env=test
	$(DOCKER_PHP) bin/console doctrine:migrations:migrate --no-interaction --env=test
	$(DOCKER_PHP) php -d memory_limit=512M bin/phpunit
database:
	$(DOCKER_PHP) bin/console d:d:d --force --no-interaction --if-exists
	$(DOCKER_PHP) bin/console d:d:c --no-interaction
	$(DOCKER_PHP) bin/console d:m:m --no-interaction
cache:
	$(DOCKER_PHP) rm -rf var/cache
	$(DOCKER_PHP) rm -rf var/phpstan