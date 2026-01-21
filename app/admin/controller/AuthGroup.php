<?php
namespace app\admin\controller;

use app\model\AuthGroup as AuthGroupModel;
use app\model\AuthRule as AuthRuleModel;
use app\model\AuthGroupAccess as AuthGroupAccessModel;
use app\validate\AuthGroupValidate;
use app\BaseController;
use think\facade\View;
use think\Request;

class AuthGroup extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index()
    {
        $data = AuthGroupModel::order('sort', 'asc')->paginate(12);
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 显示创建资源表单页.
     *
     * @return \think\Response
     */
    public function create()
    {
        return View::fetch();
    }
    /**
     * 保存新建的资源
     *
     * @param  \think\Request  $request
     * @return \think\Response
     */
    public function save(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new AuthGroupValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = AuthGroupModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/authGroup']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    /**
     * 显示指定的资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function read($id)
    {
        // 角色
        $group = AuthGroupModel::where('id', $id)->find();
        // dump($group);die;
        View::assign('group', $group);
        // 权限
        $typelist = new AuthRuleModel;
        $data = $typelist->typetree();
        // dump($data);die;
        $arr = explode(',', $group['rules']);
        foreach ($data as $key => $value) {
            if (in_array($value['id'], $arr)) {
                $value['access'] = 1;
            }else{
                $value['access'] = 0;
            }
        }
        // dump($data);die;
        View::assign('data', $data);
        return View::fetch();
    }
    public function saverules(Request $request)
    {
        $input = $request->post();
        if (isset($input['rule_id'])) {
            $rules = implode(',', $input['rule_id']);
            $ret = AuthGroupModel::where('id', $input['group_id'])->update(['rules' => $rules]);
            if ($ret) {
                return json(['code' => 1, 'msg' => '设置成功', 'url' => '/' . config('app.path') . '/authGroup']);
            }else{
                return json(['code' => 1, 'msg' => '设置成功', 'url' => '/' . config('app.path') . '/authGroup']);
            }   
        }else{
            $this->error('请选择权限！');
        }
    }
    /**
     * 显示编辑资源表单页.
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function edit(int $id)
    {
        // 根据id查询
        $data = AuthGroupModel::find($id);
        // 读取栏目
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 保存更新的资源
     *
     * @param  \think\Request  $request
     * @param  int  $id
     * @return \think\Response
     */
    public function update(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new AuthGroupValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            unset($input['_method']);
            $ret = AuthGroupModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/authGroup']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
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
            $auth = AuthGroupAccessModel::where('group_id', $id)->find();
            if ($auth) {
                return json(['code' => 0, 'msg' => '请先删除当前部门所有人员再删除！']);
            }
            $ret = AuthGroupModel::destroy($id);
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
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = AuthGroupModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax+layui修改状态
    public function status(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = AuthGroupModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
}
