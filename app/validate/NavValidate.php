<?php
namespace app\validate;

use think\Validate;

class NavValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|导航名称' => 'require',
        'litpic1|默认图标' => 'require',
        'litpic2|选中图标' => 'require',
        'urls_id|跳转链接' => 'require',
    ];

    // 场景验证
    public function sceneSave()
    {
        return $this->only(['title','litpic1','litpic2','urls']);
    }
    public function sceneUpdate()
    {
        return $this->only(['title','litpic1','litpic2','urls']);
    }
}
