<?php
namespace app\model;

use think\Model;
use think\model\concern\SoftDelete;

class AuthRule extends Model
{
    //引入软删除的操作方法
    use SoftDelete; 
    // 设置主键名称
    // protected $pk = 'id';
    //设置当前模型对应的完整数据表名称
    // protected $table = '';
    //软删除的字段名
    // protected $deleteTime = 'delete_time';
    // 定义软删除格式
    public function getDeleteTimeAttr($value)
    {
        if ($value != 0) {
            return date('Y:m:d H:i:s', $value);
        } else {
            return 'NULL';
        }
    }
    // 无限极分类
    public function typetree(){
        $type = AuthRule::order('sort','asc')->select();
        $data = AuthRule::sort($type);
        return $data;
    }
    public function sort($data,$pid=0,$level1=0){
        static $arr = array();
        foreach ($data as $k => $v) {
            if ($v['pid']==$pid) {
                $v['level1'] = $level1;
                $arr[] = $v;
                AuthRule::sort($data,$v['id'],$level1+1);
            }
        }
        return $arr;
    }
}