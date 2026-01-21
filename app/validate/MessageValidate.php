<?php
namespace app\validate;

use think\Validate;

class MessageValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'name|您的姓名' => 'require',
        'tell|您的手机号' => 'require',
        'message|您的留言内容' => 'require',
    ];
}
