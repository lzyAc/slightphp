<?php
require_once __DIR__."/../vendor/autoload.php";

function bench_ms(callable $fn){
	$start = microtime(true);
	$result = $fn();
	return array($result, round((microtime(true)-$start)*1000,3));
}
function assert_true($condition,$message){
	if(!$condition){
		throw new RuntimeException($message);
	}
}
function new_db($path,$pool){
	SDb::setConnectionPoolEnabled($pool);
	$db = new SDb;
	$ok = $db->init(array(
		"engine"=>"pdo_sqlite",
		"database"=>$path,
		"persistent"=>false,
	));
	assert_true($ok,"db init failed");
	return $db;
}

$iterations = isset($argv[1]) ? max(1,(int)$argv[1]) : 500;
$dbFile = sys_get_temp_dir()."/slightphp-db-cache-bench.sqlite";
$cacheDir = sys_get_temp_dir()."/slightphp-cache-bench";
@unlink($dbFile);

$setup = new_db($dbFile,false);
$setup->execute("CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, score INTEGER)");
$setup->insert("users",array("name"=>"before","score"=>1));
\SlightPHP\Db::clearConnectionPool();
\SlightPHP\Db::resetConnectionStats();

list($_,$unpooledConnectMs) = bench_ms(function() use ($dbFile,$iterations){
	for($i=0;$i<$iterations;$i++){
		$db = new_db($dbFile,false);
		$db->query("SELECT 1");
	}
});
$unpooledStats = \SlightPHP\Db::getConnectionStats();

\SlightPHP\Db::clearConnectionPool();
\SlightPHP\Db::resetConnectionStats();
list($_,$pooledConnectMs) = bench_ms(function() use ($dbFile,$iterations){
	for($i=0;$i<$iterations;$i++){
		$db = new_db($dbFile,true);
		$db->query("SELECT 1");
	}
});
$pooledStats = \SlightPHP\Db::getConnectionStats();

$db = new_db($dbFile,true);
$insertId = $db->table("users")->insert(array("name"=>"builder","score"=>7));
$row = $db->table("users")->where("id",$insertId)->first();
assert_true($row["name"]==="builder","query builder first failed");
$updated = $db->table("users")->where("id",$insertId)->update(array("score"=>9));
assert_true($updated>=0,"query builder update failed");
$row = $db->table("users")->where(array("id"=>$insertId))->first();
assert_true((int)$row["score"]===9,"query builder update value failed");

$cache = SCache::simple("file",array("dir"=>$cacheDir,"depth"=>2));
assert_true($cache!==false,"simple cache init failed");
assert_true($cache->set("name","slightphp",60),"simple cache set failed");
assert_true($cache->get("name")==="slightphp","simple cache get failed");
assert_true($cache->has("name"),"simple cache has failed");
assert_true($cache->setMultiple(array("a"=>1,"b"=>2),60),"simple cache setMultiple failed");
$multiple = $cache->getMultiple(array("a","b","missing"),"default");
assert_true($multiple["a"]===1 && $multiple["missing"]==="default","simple cache getMultiple failed");
assert_true($cache->delete("name"),"simple cache delete failed");

list($_,$cacheMs) = bench_ms(function() use ($cache,$iterations){
	for($i=0;$i<$iterations;$i++){
		$key = "k".$i;
		$cache->set($key,$i,60);
		$cache->get($key);
	}
});

$report = array(
	"iterations"=>$iterations,
	"db"=>array(
		"unpooled"=>array(
			"total_ms"=>$unpooledConnectMs,
			"avg_ms"=>round($unpooledConnectMs/$iterations,4),
			"stats"=>$unpooledStats,
		),
		"pooled"=>array(
			"total_ms"=>$pooledConnectMs,
			"avg_ms"=>round($pooledConnectMs/$iterations,4),
			"stats"=>$pooledStats,
		),
		"query_builder"=>array(
			"insert_id"=>(int)$insertId,
			"updated_rows"=>(int)$updated,
			"selected_row"=>$row,
		),
	),
	"cache"=>array(
		"engine"=>"file",
		"total_ms"=>$cacheMs,
		"avg_set_get_ms"=>round($cacheMs/$iterations,4),
		"ops_per_second"=>round(($iterations*2)/max($cacheMs/1000,0.0001),2),
	),
);

echo json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;
?>
