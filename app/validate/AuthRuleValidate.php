<?php
namespace app\validate;

use think\Validate;

class AuthRuleValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'pid|一级菜单' => 'require',
        'icon|导航图标' => 'require',
        'name|权限名称' => 'require|unique:auth_rule',
        'title|中文标题' => 'require',
        'linkurl|跳转链接' => 'require',
    ];
    // 验证场景
    public function sceneSave()
    {
        return $this->only(['name','title']);
    }
    public function sceneSave1()
    {
        return $this->only(['icon','title']);
    }
    public function sceneSave2()
    {
        return $this->only(['pid','title','name','linkurl']);
    }
}
