<?php

namespace app\validate;

use think\Validate;

class ArticleValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名'	=>	['规则1','规则2'...]
     *
     * @var array
     */	
	protected $rule = [
        'title|文章标题' => 'require',
        // 'body|文章内容' => 'require',
    ];
}
