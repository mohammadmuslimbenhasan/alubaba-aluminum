<?php
namespace app\model;

use think\Model;
use think\model\concern\SoftDelete;

class User extends Model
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
    // 检查用户是否登录
    public function checkUser(array $data)
    {
        $ret = $this->where('username', $data['username'])->find();
        if (!$ret) {
            return false;
        }
        // 判断密码是否正确
        $pwd = $ret['password'];
        $inputpwd = md5($data['password']);
        if ($pwd != $inputpwd) {
            return false;
        }
        return true;
    }
    // 模型关联
    public function region()
    {
        return $this->belongsTo('Region', 'region_id');
    }
    public function city()
    {
        return $this->belongsTo('Region', 'city_id');
    }
    public function province()
    {
        return $this->belongsTo('Region', 'province_id');
    }
    
}
