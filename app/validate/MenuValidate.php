<?php
namespace app\validate;

use think\Validate;

class MenuValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|导航名称' => 'require',
        'litpic|图片路径' => 'require',
        'urls_id|跳转链接' => 'require',
    ];

    // 场景验证
    public function sceneSave()
    {
        return $this->only(['title','urls']);
    }
    public function sceneUpdate()
    {
        return $this->only(['title','urls']);
    }
}
