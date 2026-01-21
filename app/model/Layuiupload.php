<?php
namespace app\model;

use think\Model;
use think\model\concern\SoftDelete;

class Layuiupload extends Model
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
    //获取器
    // public function getTypeAttr($value){
    //     $type = [1=>'文章列表',2=>'产品列表',3=>'图片列表',4=>'其他列表',5=>'单页面'];
    //     return $type[$value];
    // }
}