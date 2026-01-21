<?php
namespace app\model;

use think\Model;
use think\model\concern\SoftDelete;

class Article extends Model
{
    //引入软删除的操作方法
    use SoftDelete;
    // 搜索器
    // public function searchTitleAttr($query, $value)
    // {
    //     $query->where('title','like', $value . '%');
    // }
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
    // 关联模型
    public function arctype()
    {
        return $this->belongsTo('arctype');
    }
    public function recposdata()
    {
        return $this->hasMany('recposdata');
    }
    
}
