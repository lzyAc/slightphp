PHP ?= php
HOST ?= 127.0.0.1
PORT ?= 8000
DOCROOT ?= samples/www
PIDFILE ?= .server.pid
LOGFILE ?= .server.log

.PHONY: help install run start stop restart status logs

help:
	@echo "SlightPHP local server"
	@echo ""
	@echo "Targets:"
	@echo "  make install   Install Composer dependencies"
	@echo "  make run       Run PHP dev server in the foreground"
	@echo "  make start     Start PHP dev server on http://$(HOST):$(PORT)"
	@echo "  make stop      Stop PHP dev server"
	@echo "  make restart   Restart PHP dev server"
	@echo "  make status    Show server status"
	@echo "  make logs      Tail server log"
	@echo ""
	@echo "Overrides:"
	@echo "  make start PORT=8080"

install:
	composer install

run:
	"$(PHP)" -S "$(HOST):$(PORT)" -t "$(DOCROOT)"

start:
	@if lsof -tiTCP:$(PORT) -sTCP:LISTEN >/dev/null 2>&1; then \
		pid="$$(lsof -tiTCP:$(PORT) -sTCP:LISTEN | head -n 1)"; \
		echo "$$pid" > "$(PIDFILE)"; \
		echo "Server already running on port $(PORT): http://$(HOST):$(PORT) (pid $$pid)"; \
	else \
		: > "$(LOGFILE)"; \
		nohup "$(PHP)" -S "$(HOST):$(PORT)" -t "$(DOCROOT)" > "$(LOGFILE)" 2>&1 & \
		echo $$! > "$(PIDFILE)"; \
		sleep 1; \
		if kill -0 "$$(cat "$(PIDFILE)")" 2>/dev/null; then \
			echo "Server started: http://$(HOST):$(PORT) (pid $$(cat "$(PIDFILE)"))"; \
			echo "Log: $(LOGFILE)"; \
		else \
			echo "Server failed to start. See $(LOGFILE)"; \
			rm -f "$(PIDFILE)"; \
			exit 1; \
		fi; \
	fi

stop:
	@if lsof -tiTCP:$(PORT) -sTCP:LISTEN >/dev/null 2>&1; then \
		pid="$$(lsof -tiTCP:$(PORT) -sTCP:LISTEN | head -n 1)"; \
		if kill "$$pid"; then \
			rm -f "$(PIDFILE)"; \
			echo "Server stopped on port $(PORT) (pid $$pid)"; \
		else \
			echo "Failed to stop server on port $(PORT) (pid $$pid)"; \
			exit 1; \
		fi; \
	else \
		rm -f "$(PIDFILE)"; \
		echo "Server is not running"; \
	fi

restart: stop start

status:
	@if lsof -tiTCP:$(PORT) -sTCP:LISTEN >/dev/null 2>&1; then \
		pid="$$(lsof -tiTCP:$(PORT) -sTCP:LISTEN | head -n 1)"; \
		echo "$$pid" > "$(PIDFILE)"; \
		echo "Server running on port $(PORT): http://$(HOST):$(PORT) (pid $$pid)"; \
	else \
		rm -f "$(PIDFILE)"; \
		echo "Server is not running"; \
	fi

logs:
	@touch "$(LOGFILE)"
	tail -f "$(LOGFILE)"
