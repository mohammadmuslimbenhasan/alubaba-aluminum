<?php
namespace app\validate;

use think\Validate;

class AdminValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'name|用户姓名' => 'require',
        'username|登录账号' => 'require|unique:admin',
        'password|密码' => 'require',
    ];
    // 验证场景
    public function sceneLogin()
    {
        return $this->only(['username','password'])->remove('username', 'unique');
    }
    public function sceneSave()
    {
        return $this->only(['name','username','password']);
    }
    public function sceneUpdate()
    {
        return $this->only(['name','username']);
    }
}
