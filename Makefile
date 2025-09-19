DOCKER_CMD = docker compose -f docker/compose.yml -p polis

RUN_ARGS := $(wordlist 2,$(words $(MAKECMDGOALS)),$(MAKECMDGOALS))
$(eval $(RUN_ARGS):;@:)

up:
	${DOCKER_CMD} up -d --build --remove-orphans
stop:
	${DOCKER_CMD} stop $(RUN_ARGS)
down:
	${DOCKER_CMD} down $(RUN_ARGS)
logs:
	${DOCKER_CMD} logs $(RUN_ARGS) -f
ps:
	${DOCKER_CMD} ps --all --no-trunc
cli:
	$(DOCKER_CMD) exec $(RUN_ARGS) sh
seed:
	${DOCKER_CMD} exec -i php sh -c "php artisan migrate:fresh --seed"
cs-fix:
	${DOCKER_CMD} exec -i php sh -c "vendor/bin/php-cs-fixer fix"
stan:
	${DOCKER_CMD} exec -i php sh -c "vendor/bin/phpstan analyse"
test:
	${DOCKER_CMD} exec -i php php artisan test
