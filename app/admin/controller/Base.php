<?php
namespace app\admin\controller;

use app\model\Admin as AdminModel;
use app\model\AuthRule as AuthRuleModel;
use app\model\AuthGroup as AuthGroupModel;
use app\model\Navlist as NavlistModel;
use app\BaseController;
use think\facade\View;
use think\facade\Request;
use think\Response;
use think\facade\Db;
use auth\Auth;

class Base extends BaseController
{
    protected function initialize()
    {
        // 获取env系统设置
        $sys = getsys();
        View::assign('sys',$sys);
        // 权限检测
        $admin_id = session('admin.id');
        $gid = AdminModel::where('id', $admin_id)->value('group_id');
        $module = Request::root();
        $con = Request::controller();
        $action = Request::action();
        $name = $con.'/'.$action;
        View::assign('authname',$name);
        // 获取应用目录
        $path = config('app.path');
        View::assign('path',$path);
        // 获取url类型
        $url_type = config('app.url_type');
        View::assign('url_type',$url_type);
        // 后台导航
        View::assign('navlist',NavlistModel::where('status',1)->order('sort', 'asc')->select());
        // 检测是否是超级管理员
        if ($gid !=1 ) {
            // 权限验证
            $authrules = '';
            // 普通会员菜单调用
            $rules = AuthGroupModel::where('id', $gid)->value('rules');
            $rules = explode(',',$rules);
            $nav = AuthRuleModel::order('sort', 'asc')->select($rules)->toArray();
            $authnav = [];
            // 主导航
            foreach ($nav as $key => $value) {
                if($value['level'] == 2) {
                   $authnav[] = $value;
                }
            }
            foreach($authnav as $key => $item){
                foreach($nav as $k => $v){
                    if ($v['pid'] == $item['id']) {
                        $authnav[$key]['son'][] = $v; 
                    }
                }
            }
            // halt($authnav);
            View::assign('authnav', $authnav);
            // 权限验证
            $arr = AuthRuleModel::where('type', 1)->column('name');
            if(in_array($name,$arr)){
                $auth = Auth::instance();
                if (!$auth->check($name,$admin_id)) {
                    return $this->error('您没有权限访问这个栏目！');
                }
            }
        }else{
            // 超级管理员菜单调用
            $authnav = AuthRuleModel::where('level', 2)->where('menu', 1)->order('sort', 'asc')->select();
            foreach ($authnav as $key => $value) {
                if(AuthRuleModel::where('pid', $value['id'])->find()) {
                    $authnav[$key]['son'] = AuthRuleModel::where('pid', $value['id'])->where('menu', 1)->order('sort', 'asc')->select();
                }else{
                    $authnav[$key]['son'] = '';
                }
            }
            View::assign('authnav',$authnav);
        } 
    }
    // 手动跳转
    // return $this->jump('测试跳转','/', 0);
    public function jump($msg, $url = '/', $code = 0)
    {
        $data['code'] = $code;
        $data['msg'] = $msg;
        $data['url'] = $url;
        View::assign('data', $data);
        if($code == 0){
            return View::fetch('/jump/error');
        }
        if($code == 1){
            return View::fetch('/jump/success');
        }
        return View::fetch('/jump/index');
    }
    // 写入日志
    public function record($title, $mark, $type, $json1 = '', $json2 = '')
    {
        $data['admin_id'] = session('admin.id');
        $data['title'] = $title;
        $data['mark'] = $mark;
        $data['type'] = $type;
        if ($json1 != null) {
            $data['json1'] = json_encode($json1);
        }
        if ($json2 != null) {
            $data['json2'] = json_encode($json2);
        }
        $data['ip'] = request()->ip();
        RecordModel::create($data);
    }
    // API标准结构
    protected function api($data, string $msg = '数据获取成功', int $code = 1, string $type = 'json') : Response
    {
        // 标准api结构生成
        $result = [
            // 状态码
            'code' => $code,
            // 消息
            'msg'  => $msg,
            // 数据
            'data' => $data
        ];
        // 返回api接口
        return Response::create($result, $type);
    }
    // 方法不存在的错误
    public function __call($name, $arguments){
        return json(['code'=>404,'msg'=>'资源不存在~~FF~~']);
    }
}
