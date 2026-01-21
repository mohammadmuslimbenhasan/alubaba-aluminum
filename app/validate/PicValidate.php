<?php
namespace app\validate;

use think\Validate;

class PicValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|图片名称' => 'require',
        'litpic|图片路径' => 'require',
    ];
}
