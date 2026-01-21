<?php
namespace app\validate;

use think\Validate;

class NavlistValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|导航名称' => 'require|unique:navlist',
        'icon|导航图标' => 'require',
        'url|链接地址' => 'require',
    ];
    // 场景验证
    public function sceneSave()
    {
        return $this->only(['title','icon','url']);
    }
    public function sceneUpdate()
    {
        return $this->only(['title','icon','url']);
    }
}
