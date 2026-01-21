<?php
namespace app\admin\controller;

use app\model\Message as MessageModel;
use app\BaseController;
use think\facade\View;
use think\Request;

class Message extends Base
{
    // 留言列表
    public function index(Request $request)
    {
        $keys = ['time' => '','keywords' => ''];
        View::assign('keys', $keys);
        $keys = $request->get();
        if ($keys != null) {
            $where = [];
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
                $where[] = ['id|name|tell|message', 'like', '%' . $keys['keywords'] . '%'];
            }else{
                $keys['keywords'] = '';
            }
            View::assign('keys', $keys);
            // 数据查询
            $data = MessageModel::where($where)->whereBetweenTime('create_time', $time1,$time2)->order('id', 'desc')->paginate(['list_rows' => 10, 'query' => $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = MessageModel::order('id', 'desc')->paginate(13);
        View::assign('data', $data);
        return View::fetch();
    }
    // 标记已读
    public function isread(int $id)
    {
        $ret = MessageModel::where('id', $id)->update(['type' => 1]);
        if ($ret) {
            return json(['code' => 1, 'msg' => '标记成功']);
        } else {
            return json(['code' => 0, 'msg' => '操作失败！']);
        }
    }
    // 全部标记已读
    public function allread()
    {
        $ret = MessageModel::where('type', 0)->update(['type' => 1]);
        return json(['code' => 1, 'msg' => '标记成功']);
    }
    // 删除
    public function delete(int $id)
    {
        if (request()->isAjax()) {
            $ret = MessageModel::destroy($id);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
}
