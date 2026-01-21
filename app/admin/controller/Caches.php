<?php
namespace app\admin\controller;

use app\model\Admin as AdminModel;
use app\model\AuthRule as AuthRuleModel;
use app\BaseController;
use think\facade\View;
// use think\Request;
use think\facade\Request;
use think\facade\Cache;
use auth\Auth;

class Caches extends BaseController
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index()
    {
        $uid = session('admin.id');
        $gid = AdminModel::where('id', $uid)->value('group_id');
        if ($gid !=1 ) {
            $module = Request::root();
            $con = Request::controller();
            $action = Request::action();
            $name = $con . '/' . $action;
            // dump($name);
            // 权限验证
            $arr = AuthRuleModel::where('type', 1)->column('name');
            // dump($arr);
            if(in_array($name,$arr)){
                $auth = Auth::instance();
                // halt($auth->check($name,$uid));
                if (!$auth->check($name,$uid)) {
                    return $this->error('您没有权限访问这个栏目！');
                }
            }
        }
        $module = Request::root();
        $con = Request::controller();
        $action = Request::action();
        $name = $con . '/' . $action;
        View::assign('authname', $name);
        $path = config('app.path');
        View::assign('path',$path);
        $data = Cache::get('chname');
        View::assign('data',$data);
        return View::fetch();
    }
    public function add()
    {
        if (request()->isAjax()) { 
            $uid = session('admin.id');
            $gid = AdminModel::where('id', $uid)->value('group_id');
            if ($gid !=1 ) {
                $module = Request::root();
                $con = Request::controller();
                $action = Request::action();
                $name = $con . '/' . $action;
                // 权限验证
                $arr = AuthRuleModel::where('type', 1)->column('name');
                if(in_array($name,$arr)){
                    $auth = Auth::instance();
                    if (!$auth->check($name,$uid)) {
                        return $this->error('您没有权限访问这个栏目！');
                    }
                }
            }
            $input = Request::post();
            // halt($input);
            if ($input['add1'] == null || $input['add2'] == null) {
                return json(['code' => 0, 'msg' => '请输入参数值！']);
            }
            cache($input['add1'],$input['add2']);
            return json(['code' => 1, 'msg' => '写入成功']);
        } else {
            return json(['code' => 0, 'msg' => '非法请求！！']);
        }
    }
    public function del()
    {
        if (request()->isAjax()) {
            $uid = session('admin.id');
            $gid = AdminModel::where('id', $uid)->value('group_id');
            if ($gid !=1 ) {
                $module = Request::root();
                $con = Request::controller();
                $action = Request::action();
                $name = $con . '/' . $action;
                // 权限验证
                $arr = AuthRuleModel::where('type', 1)->column('name');
                if(in_array($name,$arr)){
                    $auth = Auth::instance();
                    if (!$auth->check($name,$uid)) {
                        return $this->error('您没有权限访问这个栏目！');
                    }
                }
            }
            $input = Request::post();
            if (!session($input['del'])) {
                return json(['code' => 0, 'msg' => '无此SESSION!']);
            }
            if ($input['del'] == null && $input['del'] != 0) {
                return json(['code' => 0, 'msg' => '请输入参数值！']);
            }
            cache($input['del'],null);
            return json(['code' => 1, 'msg' => '清除成功']);
        } else {
            return json(['code' => 0, 'msg' => '非法请求！！']);
        }
    }
    public function delall()
    {
        if (request()->isAjax()) {
            $uid = session('admin.id');
            $gid = AdminModel::where('id', $uid)->value('group_id');
            if ($gid !=1 ) {
                $module = Request::root();
                $con = Request::controller();
                $action = Request::action();
                $name = $con . '/' . $action;
                // 权限验证
                $arr = AuthRuleModel::where('type', 1)->column('name');
                if(in_array($name,$arr)){
                    $auth = Auth::instance();
                    if (!$auth->check($name,$uid)) {
                        return $this->error('您没有权限访问这个栏目！');
                    }
                }
            }
            cache(null);
            return json(['code' => 1, 'msg' => '清空成功']);
        } else {
            return json(['code' => 0, 'msg' => '非法请求！！']);
        }
    }   
}
