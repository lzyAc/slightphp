<?php
/*{{{LICENSE
+-----------------------------------------------------------------------+
| SlightPHP Framework                                                   |
+-----------------------------------------------------------------------+
| This program is free software; you can redistribute it and/or modify  |
| it under the terms of the GNU General Public License as published by  |
| the Free Software Foundation. You should have received a copy of the  |
| GNU General Public License along with this program.  If not, see      |
| http://www.gnu.org/licenses/.                                         |
| Copyright (C) 2008-2009. All Rights Reserved.                         |
+-----------------------------------------------------------------------+
| Supports: http://www.slightphp.com                                    |
+-----------------------------------------------------------------------+
}}}*/

namespace SlightPHP;

class SimpleCache{
	private $engine;

	public function __construct($engine){
		$this->engine=$engine;
	}
	public function get($key,$default=null){
		$value = $this->engine->get($key);
		return $value===false ? $default : $value;
	}
	public function set($key,$value,$ttl=null){
		return (bool)$this->engine->set($key,$value,$this->normalizeTtl($ttl));
	}
	public function delete($key){
		return (bool)$this->engine->del($key);
	}
	public function clear(){
		return false;
	}
	public function getMultiple($keys,$default=null){
		$result=array();
		foreach($keys as $key){
			$result[$key]=$this->get($key,$default);
		}
		return $result;
	}
	public function setMultiple($values,$ttl=null){
		$ok=true;
		foreach($values as $key=>$value){
			$ok = $this->set($key,$value,$ttl) && $ok;
		}
		return $ok;
	}
	public function deleteMultiple($keys){
		$ok=true;
		foreach($keys as $key){
			$ok = $this->delete($key) && $ok;
		}
		return $ok;
	}
	public function has($key){
		return $this->engine->get($key)!==false;
	}
	private function normalizeTtl($ttl){
		if($ttl===null){
			return -1;
		}
		if($ttl instanceof \DateInterval){
			$now = new \DateTimeImmutable();
			return $now->add($ttl)->getTimestamp()-$now->getTimestamp();
		}
		return (int)$ttl;
	}
}
?>
