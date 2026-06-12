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

class DbQuery{
	private $db;
	private $table;
	private $condition=array();
	private $items="";
	private $groupby="";
	private $orderby="";
	private $leftjoin="";
	private $limit=0;
	private $page=1;
	private $count=false;

	public function __construct(Db $db,$table){
		$this->db=$db;
		$this->table=$table;
	}
	public function select($items=""){
		$this->items=$items;
		return $this;
	}
	public function where($condition,$value=null){
		if(is_string($condition) && func_num_args()>1){
			$this->condition[$condition]=$value;
		}elseif(is_array($condition) || is_object($condition)){
			foreach($condition as $key=>$item){
				$this->condition[$key]=$item;
			}
		}
		return $this;
	}
	public function whereRaw($condition,$params=array()){
		$this->db->setSupportBind(true);
		$this->condition[$condition]=$params;
		return $this;
	}
	public function groupBy($groupby){
		$this->groupby=$groupby;
		return $this;
	}
	public function orderBy($orderby){
		$this->orderby=$orderby;
		return $this;
	}
	public function leftJoin($leftjoin){
		$this->leftjoin=$leftjoin;
		return $this;
	}
	public function limit($limit,$page=1){
		$this->limit=(int)$limit;
		$this->page=(int)$page;
		return $this;
	}
	public function withCount($count=true){
		$this->count=(bool)$count;
		return $this;
	}
	public function get(){
		$this->applyPaging();
		return $this->db->select(
			$this->table,
			$this->condition,
			$this->items,
			$this->groupby,
			$this->orderby,
			$this->leftjoin
		);
	}
	public function first(){
		$this->limit(1,1);
		$this->withCount(false);
		$data=$this->get();
		return $data->items[0]??false;
	}
	public function insert($items,$update=array(),$ignore=false){
		return $this->db->insert($this->table,$items,false,false,$update,$ignore);
	}
	public function update($items){
		return $this->db->update($this->table,$this->condition,$items);
	}
	public function delete(){
		return $this->db->delete($this->table,$this->condition);
	}
	private function applyPaging(){
		$this->db->setCount($this->count);
		$this->db->setPage($this->page);
		$this->db->setLimit($this->limit);
	}
}
?>
