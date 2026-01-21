<?php
namespace app\validate;

use think\Validate;

class CertificateValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名' =>  ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'category_id|奖项' => 'require',
        'number|编号' => 'require',
        'name|姓名' => 'require',
        'mobile|电话' => 'require',
        'unit|单位' => 'require',
        'level|等级' => 'require',
        'num|验证码获取次数' => 'require',
        'file|文件' => 'require',
        'smscode|手机验证码' => 'require',
    ];
    // 场景验证
    public function sceneSave()
    {
        return $this->only(['category_id','number','mobile']);
    }
    public function sceneUpdate()
    {
        return $this->only(['category_id','number','mobile','num']);
    }
    public function sceneImport()
    {
        return $this->only(['category_id','file']);
    }
    public function sceneGetcert1()
    {
        return $this->only(['name','mobile','smscode']);
    }
    public function sceneGetcert2()
    {
        return $this->only(['unit','mobile','smscode']);
    }
}
