<?php
namespace app\admin\controller;

use app\model\Recposdata as RecposdataModel;
use app\model\Recpos as RecposModel;
use app\BaseController;
use think\facade\View;
use think\Request;

class Recposdata extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index()
    {
        // 分类
        return View::fetch();
    }
    /**
     * 显示指定的资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function read(int $id)
    {
        $data = RecposdataModel::where('recpos_id', $id)->order('sort', 'asc')->paginate(1000);
        View::assign('data', $data);
        $type = RecposModel::where('id', $id)->value('type');
        View::assign('type', $type);
        return View::fetch();
    }
    /**
     * 删除指定资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function delete(int $id)
    {
        if (request()->isAjax()) {
            $ret = RecposdataModel::destroy($id);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax排序
    public function sort(Request $request)
    {
        if (request()->isAjax()) {
            if (request()->isAjax()) {
                $input = $request->post();
                $id = $input['id'];
                // 入库
                $ret = RecposdataModel::where('id', $id)->update($input);
                if ($ret) {
                    return json(['code' => 1, 'msg' => '修改成功']);
                } else {
                    return json(['code' => 0, 'msg' => '操作失败！']);
                }
            } else {
                return $this->error('非法请求！！');
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    //推荐位数据添加
    public function add(Request $request)
    {
        $input = $request->post();
        if ($input['recpos_id'] == 0) {
            return $this->error('请选择推荐位！');
        }
        if (!isset($input['layTableCheckbox'])) {
            return $this->error('请选择要添加的数据！');
        }
        foreach ($input['layTableCheckbox'] as $k => $v) {
            $arr['article_id'] = $v;
            $arr['recpos_id'] = $input['recpos_id'];
            $arr['sort'] = '9';
            $auth = RecposdataModel::where('article_id', $v)->where('recpos_id', $input['recpos_id'])->find();
            if ($auth == null) {
                RecposdataModel::create($arr);
            }
        }
        return json(['code' => 1, 'msg' => '数据添加成功']);
    }
}
