<?php
require_once __DIR__."/../vendor/autoload.php";
require_once __DIR__."/../samples/app/user/db.class.php";

function assert_true($condition,$message)
{
	if(!$condition){
		throw new RuntimeException($message);
	}
}

$dbFile = sys_get_temp_dir()."/slightphp-user-crud-demo.sqlite";
@unlink($dbFile);

SDb::setConnectionPoolEnabled(true);
SDb::clearConnectionPool();
SDb::resetConnectionStats();

$db = new SDb;
$ok = $db->init(array(
	"engine"=>"pdo_sqlite",
	"database"=>$dbFile,
	"persistent"=>false,
));
assert_true($ok,"db init failed");

$userDb = new user_db($db,"pdo_sqlite");
$result = $userDb->runCrudDemo();

assert_true($result["created_id"] > 0,"create user failed");
assert_true($result["created"]["name"] === "demo_user","read created user failed");
assert_true($result["created"]["address"] === "Shanghai","read created profile failed");
assert_true((int)$result["updated"]["status"] === 2,"update user status failed");
assert_true($result["updated"]["address"] === "Hangzhou","update profile address failed");
assert_true($result["deleted"] === false,"delete user failed");

echo json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;
?>
