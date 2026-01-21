<?php
namespace app\validate;

use think\Validate;

class BannerValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'bannertype_id|图片分类' => 'require',
        'title|图片名称' => 'require',
        'litpic|图片路径' => 'require',
        'sort|图片排序' => 'require',
    ];
}
