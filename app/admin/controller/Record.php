<?php
namespace app\admin\controller;

use app\model\Record as RecordModel;
use app\model\Admin as AdminModel;
use app\model\User as UserModel;
use app\BaseController;
use think\facade\View;
use think\Request;

class Record extends Base
{
    // 列表
    public function index(Request $request)
    {
        // 管理员列表
        $admin = AdminModel::select();
        View::assign('admin', $admin);
        // 会员列表
        $user = UserModel::select();
        View::assign('user', $user);
        $keys = ['admin_id' => '', 'user_id' => '', 'time' => '', 'keywords' => ''];
        View::assign('keys', $keys);
        $keys = $request->get();
        if ($keys != null) {
            $where = [];
            // 管理员id检测
            if (isset($keys['admin_id']) and $keys['admin_id'] != null) {
                $where[] = ['admin_id', '=', $keys['admin_id']];
            }else{
                $keys['admin_id'] = '';
            }
            // 用户id检测
            if (isset($keys['user_id']) and $keys['user_id'] != null) {
                $where[] = ['user_id', '=', $keys['user_id']];
            }else{
                $keys['user_id'] = '';
            }
            // 时间段检测
            if (isset($keys['time'])) {
                if ($keys['time'] != null) {
                    $time1 = substr($keys['time'],0,10);
                    $time2 = substr($keys['time'],-10,10);
                    $time2 = date("Y-m-d", strtotime($time2) + 86400);
                }else{
                    $time1 = "2024-01-01";
                    $time2 = date("Y-m-d",strtotime("+1 day"));
                    $keys['time'] = '';
                }
            }else{
                $time1 = "2024-01-01";
                $time2 = date("Y-m-d",strtotime("+1 day"));
                $keys['time'] = '';
            }
            // 关键词检测
            if (isset($keys['keywords']) and $keys['keywords'] != null) {
                $where[] = ['id|title|mark|ip', 'like', '%' . $keys['keywords'] . '%'];
            }else{
                $keys['keywords'] = '';
            }
            View::assign('keys', $keys);
            // 数据查询
            $data = RecordModel::where($where)->whereBetweenTime('create_time', $time1,$time2)->order('id', 'desc')->paginate(['list_rows' => 10, 'query' => $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = RecordModel::order('id', 'desc')->paginate(13);
        View::assign('data', $data);
        return View::fetch();
    }
}