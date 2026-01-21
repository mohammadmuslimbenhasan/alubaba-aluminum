<?php
namespace app\validate;

use think\Validate;

class StudentValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'classes_id|班级' => 'require',
        'name|姓名' => 'require',
        'sex|性别' => 'require',
        'card|身份证号码' => 'require|unique:student',
        'mobile|电话' => 'require|unique:student',
        'mobile1|电话号码1' => 'require',
        'password|密码' => 'require',
    ];
    // 场景验证
    public function scenesave()
    {
        return $this->only(['classes_id','name','sex','card','mobile1']);
    }
    public function sceneUpdate()
    {
        return $this->only(['classes_id','name','sex','card','mobile1']);
    }
}
