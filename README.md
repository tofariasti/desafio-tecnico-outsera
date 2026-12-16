# Intervalos do Golden Raspberry Awards

API que aponta o maior e o menor intervalo entre prêmios consecutivos de produtor no Golden Raspberry Awards, categoria Pior Filme.

## Requisitos

Docker e Docker Compose. O PHP 8.3 fica na imagem do Sail. Nenhum servidor de banco.

## Instalar

```bash
composer install
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```

## CSV

O arquivo padrão é `database/data/Movielist.csv`. Outro arquivo entra por `MOVIES_CSV_PATH`.

## Subir

O compose já deixa o serviço no ar. A carga do CSV ocorre no boot. A consulta é `GET http://localhost/api/producers/award-intervals`. O compose não tem serviço de banco.

## Testes

```bash
./vendor/bin/sail test --testsuite=Feature
```

A suíte sobe o banco em memória e chama o endpoint.

## Layout

A regra dos intervalos está em `ConsecutiveAwardIntervals`. A carga do CSV está em `ImportMovieCatalog`. As fixtures dos testes ficam em `tests/Fixtures`.
