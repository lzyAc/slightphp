<?php
class user_db
{
	private $db;
	private $engineName;

	public function __construct($db = null, $engineName = null)
	{
		SDb::setConnectionPoolEnabled(true);
		$this->db = $db ?: new SDb;
		$this->engineName = $engineName ?: $this->detectEngineName();

		if($db === null){
			$ok = @$this->db->useConfig("default","main");
			if($ok === false){
				$this->engineName = "pdo_sqlite";
				SDb::clearConnectionPool();
				SDb::resetConnectionStats();
				$this->db->init(array(
					"engine"=>"pdo_sqlite",
					"database"=>sys_get_temp_dir()."/slightphp-user-demo.sqlite",
					"persistent"=>false,
				));
			}
		}
	}

	public function createTables()
	{
		if($this->engineName === "pdo_sqlite"){
			return $this->createSqliteTables();
		}
		return $this->createMysqlTables();
	}

	public function resetDemoData()
	{
		$this->db->delete("user_profile","user_id IN (SELECT id FROM user WHERE email LIKE 'demo+%@slightphp.local')");
		$this->db->delete("user","email LIKE 'demo+%@slightphp.local'");
	}

	public function createUser($name, $email, $password, $profile = array(), $status = 1)
	{
		$userId = $this->db->table("user")->insert(array(
			"name"=>$name,
			"email"=>$email,
			"password"=>md5($password),
			"status"=>$status,
		));
		if($userId === false){
			return false;
		}

		$this->db->table("user_profile")->insert(array(
			"user_id"=>$userId,
			"address"=>$profile["address"] ?? "",
			"phone"=>$profile["phone"] ?? "",
			"mobile"=>$profile["mobile"] ?? "",
		));
		return (int)$userId;
	}

	public function getUser($id)
	{
		return $this->db->table("user")
			->select(array(
				"user.id",
				"user.name",
				"user.email",
				"user.status",
				"user_profile.address",
				"user_profile.phone",
				"user_profile.mobile",
			))
			->leftJoin(array("user_profile"=>"user_profile.user_id=user.id"))
			->where("user.id",$id)
			->first();
	}

	public function getUserByEmail($email)
	{
		return $this->db->table("user")
			->where("email",$email)
			->first();
	}

	public function listUsers($limit = 20)
	{
		$data = $this->db->table("user")
			->select(array("id","name","email","status"))
			->orderBy(array("id"=>"DESC"))
			->limit($limit)
			->get();
		return $data === false ? false : $data->items;
	}

	public function updateUser($id, $userData = array(), $profileData = array())
	{
		$userRows = 0;
		$profileRows = 0;

		if(!empty($userData)){
			$userRows = $this->db->table("user")
				->where("id",$id)
				->update($userData);
			if($userRows === false){
				return false;
			}
		}

		if(!empty($profileData)){
			$profileRows = $this->db->table("user_profile")
				->where("user_id",$id)
				->update($profileData);
			if($profileRows === false){
				return false;
			}
		}

		return array("user"=>$userRows,"profile"=>$profileRows);
	}

	public function deleteUser($id)
	{
		$profileRows = $this->db->table("user_profile")
			->where("user_id",$id)
			->delete();
		$userRows = $this->db->table("user")
			->where("id",$id)
			->delete();

		if($profileRows === false || $userRows === false){
			return false;
		}
		return array("user"=>$userRows,"profile"=>$profileRows);
	}

	public function runCrudDemo()
	{
		$this->createTables();
		$this->resetDemoData();

		$email = "demo+".date("YmdHis")."@slightphp.local";
		$userId = $this->createUser("demo_user",$email,"secret123",array(
			"address"=>"Shanghai",
			"phone"=>"021-12345678",
			"mobile"=>"13800000000",
		));

		$created = $this->getUser($userId);
		$list = $this->listUsers(5);
		$updatedRows = $this->updateUser($userId,array("status"=>2),array(
			"address"=>"Hangzhou",
			"mobile"=>"13900000000",
		));
		$updated = $this->getUser($userId);
		$deletedRows = $this->deleteUser($userId);
		$deleted = $this->getUser($userId);

		return array(
			"created_id"=>$userId,
			"created"=>$created,
			"list"=>$list,
			"updated_rows"=>$updatedRows,
			"updated"=>$updated,
			"deleted_rows"=>$deletedRows,
			"deleted"=>$deleted,
			"connection_stats"=>SDb::getConnectionStats(),
		);
	}

	private function detectEngineName()
	{
		$config = SDb::getConfig("default","main");
		if(is_object($config) && isset($config->engine)){
			return $config->engine;
		}
		if(is_array($config) && isset($config["engine"])){
			return $config["engine"];
		}
		return "pdo_mysql";
	}

	private function createMysqlTables()
	{
		$userSql = 'CREATE TABLE IF NOT EXISTS user (
id int(11) NOT NULL auto_increment,
name varchar(32) not null default "",
email varchar(100) not null default "",
password varchar(32) not null default "",
status tinyint(4) default 1,
PRIMARY KEY  (id),
unique key email(email),
unique key name(name)
)';

		$profileSql = 'CREATE TABLE IF NOT EXISTS user_profile (
user_id int(11) NOT NULL,
address varchar(32) default "",
phone varchar(100) default "",
mobile varchar(32) default "",
PRIMARY KEY  (user_id)
)';

		return $this->db->execute($userSql) !== false
			&& $this->db->execute($profileSql) !== false;
	}

	private function createSqliteTables()
	{
		$userSql = 'CREATE TABLE IF NOT EXISTS user (
id INTEGER PRIMARY KEY AUTOINCREMENT,
name TEXT NOT NULL DEFAULT "",
email TEXT NOT NULL DEFAULT "",
password TEXT NOT NULL DEFAULT "",
status INTEGER DEFAULT 1,
UNIQUE(email),
UNIQUE(name)
)';

		$profileSql = 'CREATE TABLE IF NOT EXISTS user_profile (
user_id INTEGER NOT NULL,
address TEXT DEFAULT "",
phone TEXT DEFAULT "",
mobile TEXT DEFAULT "",
PRIMARY KEY (user_id)
)';

		return $this->db->execute($userSql) !== false
			&& $this->db->execute($profileSql) !== false;
	}
}
?>
