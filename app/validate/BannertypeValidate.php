<?php
namespace app\validate;

use think\Validate;

class BannertypeValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|分类名称' => 'require',
    ];
}
