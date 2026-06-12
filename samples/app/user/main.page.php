<?php
class user_main
{
	function __construct()
	{
	}

	function pageShow($inPath)
	{
		return $this->pageEntry($inPath);
	}

	function pageEntry($inPath)
	{
		$userDb = new user_db();
		$result = $userDb->runCrudDemo();

		header("Content-Type: text/html; charset=utf-8");
		echo "<!doctype html><html><head><meta charset=\"utf-8\"><title>SlightPHP User CRUD Demo</title>";
		echo "<style>body{font-family:-apple-system,BlinkMacSystemFont,Segoe UI,sans-serif;margin:32px;line-height:1.5;color:#1f2937}pre{background:#f6f8fa;border:1px solid #d0d7de;border-radius:6px;padding:16px;overflow:auto}h1{font-size:24px}</style>";
		echo "</head><body>";
		echo "<h1>SlightPHP User CRUD Demo</h1>";
		echo "<p>本页按 wiki/SDb.md 中的 user 与 user_profile 表结构，依次执行 create/read/list/update/delete。</p>";
		echo "<pre>".htmlspecialchars(json_encode($result,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),ENT_QUOTES,"UTF-8")."</pre>";
		echo "</body></html>";
	}

	function pageLogin($inPath)
	{
		echo "User Login";
	}

	function pageLogout($inPath)
	{
		echo "User Logout";
	}
}
?>
