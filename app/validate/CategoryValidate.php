<?php
namespace app\validate;

use think\Validate;

class CategoryValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'title|分类名称' => 'require',
        'litpic|图片' => 'require',
        'namezb|证书姓名坐标' => 'require',
    ];
    // 场景验证
    public function sceneSave()
    {
        return $this->only(['title','litpic','namezb']);
    }
    public function sceneUpdate()
    {
        return $this->only(['title','litpic','namezb']);
    }
}
