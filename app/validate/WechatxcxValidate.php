<?php
namespace app\validate;

use think\Validate;

class WechatxcxValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|参数名' => 'require|unique:wechatxcx',
        'value|参数内容' => 'require',
    ];
}
