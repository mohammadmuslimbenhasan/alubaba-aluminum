<?php
namespace app\validate;

use think\Validate;

class SysconValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|参数名' => 'require|unique:syscon',
        'value|参数内容' => 'require',
    ];
    // 验证场景
    public function sceneUpdate()
    {
        return $this->only(['value']);
    }
}
