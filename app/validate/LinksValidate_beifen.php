<?php
namespace app\validate;

use think\Validate;

class LinksValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|友情链接名称' => 'require|unique:links',
        'linkurl|链接地址' => 'require',
    ];
    // 场景验证
    public function sceneSave()
    {
        return $this->only(['title','linkurl']);
    }
    public function sceneUpdate()
    {
        return $this->only(['title','linkurl']);
    }
}
