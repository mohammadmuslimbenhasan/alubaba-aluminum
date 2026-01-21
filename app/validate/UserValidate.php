<?php
namespace app\validate;

use think\Validate;

class UserValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'nickName|小程序昵称' => 'require',
        'name|姓名' => 'require',
        'avatarUrl|小程序头像' => 'require',
        'real_name|真实姓名' => 'require',
        'mobile|电话' => 'require|mobile|unique:user',
        'username|用户登录用户名' => 'require|unique:user',
        'password|密码' => 'require',
        'province_id|省份' => 'require',
        'city_id|城市' => 'require',
        'region_id|地区' => 'require',

        
    ];
    // 验证场景
    public function sceneSave()
    {
        return $this->only(['name','mobile','username','province_id','city_id','region_id','password']);
    }
    public function sceneUpdate()
    {
        return $this->only(['name','mobile','username','province_id','city_id','region_id']);
    }
    // 用户登录
    public function sceneUserlogin()
    {
        return $this->only(['username','password'])->remove('username', 'unique');
    }
    // 用户注册
    public function sceneRegister()
    {
        return $this->only(['name','mobile','password']);
    }
}
