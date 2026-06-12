# Database And Cache Modernization

This document covers the first Database / Cache upgrade slice. The goal is to improve infrastructure ergonomics without changing existing `SDb` and `SCache` calls.

## Scope

- Add opt-in PDO connection reuse and connection statistics.
- Add an optional Query Builder for common table operations.
- Add a PSR-16-style cache facade over existing cache engines.
- Keep the old APIs working.

## Database Connection Management

Connection pooling is disabled by default so old request-per-object behavior remains unchanged.

```php
SDb::setConnectionPoolEnabled(true);

$db = new SDb;
$db->init(array(
    "engine" => "pdo_mysql",
    "host" => "127.0.0.1",
    "port" => 3306,
    "database" => "test",
    "user" => "root",
    "password" => "",
    "persistent" => false,
));

$stats = SDb::getConnectionStats();
```

Useful methods:

- `SDb::setConnectionPoolEnabled(true|false)`
- `SDb::isConnectionPoolEnabled()`
- `SDb::clearConnectionPool()`
- `SDb::resetConnectionStats()`
- `SDb::getConnectionStats()`

The stats contain:

- `created`: physical PDO engines created by SlightPHP
- `reused`: calls that reused an engine from the pool
- `failed`: failed connection attempts
- `poolSize`: active pool entries
- `poolEnabled`: current pool switch

## Query Builder

The Query Builder is optional and deliberately small. It wraps the existing `select`, `insert`, `update`, and `delete` behavior.

```php
$db = new SDb;
$db->useConfig("default", "main");

$id = $db->table("users")->insert(array(
    "name" => "alice",
    "score" => 10,
));

$row = $db->table("users")
    ->where("id", $id)
    ->first();

$db->table("users")
    ->where("id", $id)
    ->update(array("score" => 11));

$list = $db->table("users")
    ->select(array("id", "name", "score"))
    ->whereRaw("score > ?", array(5))
    ->orderBy(array("score DESC"))
    ->limit(20)
    ->get();
```

The old API remains valid:

```php
$db->select("users", array("id" => 1));
$db->insert("users", array("name" => "alice"));
```

## PSR-16-Style Cache Facade

`SCache::simple()` creates a cache object with common Simple Cache method names.

```php
$cache = SCache::simple("file", array(
    "dir" => "/tmp/slightphp-cache",
    "depth" => 2,
));

$cache->set("name", "SlightPHP", 60);
$value = $cache->get("name", "default");
$cache->has("name");
$cache->delete("name");

$cache->setMultiple(array("a" => 1, "b" => 2), 60);
$values = $cache->getMultiple(array("a", "b", "missing"), null);
$cache->deleteMultiple(array("a", "b"));
```

The facade is PSR-16-style, but this fork does not yet add `psr/simple-cache` as a dependency. That keeps the first upgrade small and avoids changing the package contract before the Composer cleanup phase.

## Local Benchmark

Run:

```bash
php tests/db_cache_benchmark.php 500
```

The script uses SQLite and file cache so it can run on a clean Mac without MySQL, Redis, or Memcache.

It compares:

- DB init/query with connection pooling disabled
- DB init/query with connection pooling enabled
- Query Builder insert/select/update
- Simple Cache set/get pressure loop

Example output shape:

```json
{
  "iterations": 500,
  "db": {
    "unpooled": {
      "total_ms": 30.1,
      "avg_ms": 0.0602
    },
    "pooled": {
      "total_ms": 12.2,
      "avg_ms": 0.0244
    }
  },
  "cache": {
    "engine": "file",
    "ops_per_second": 10000
  }
}
```

## Current Local Result

Command:

```bash
php tests/db_cache_benchmark.php 5000
```

Result on the local Mac:

| Case | Total | Average | Connection stats |
| --- | ---: | ---: | --- |
| DB without pool | 181.715 ms | 0.0363 ms | created 5000, reused 0 |
| DB with pool | 6.638 ms | 0.0013 ms | created 1, reused 4999 |
| File cache set/get | 608.858 ms | 0.1218 ms | 16424.19 ops/sec |

The benchmark also verifies Query Builder insert/select/update and Simple Cache `set`, `get`, `has`, `delete`, `setMultiple`, and `getMultiple`.
