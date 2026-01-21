<?php
namespace app\model;

use think\Model;
// use app\BaseController;
use think\facade\Db;
use think\model\concern\SoftDelete;

class Recposdata extends Model
{
    //引入软删除的操作方法
    use SoftDelete; 
    // 关联模型
    public function recpos()
    {
        return $this->belongsTo('recpos');
    }
    // 1关联文章
    public function article()
    {
        return $this->belongsTo('article');
    }
}