<?php
namespace app\admin\controller;

use app\model\AuthRule as AuthRuleModel;
use app\validate\AuthRuleValidate;
use app\BaseController;
use think\facade\View;
use think\Request;



class AuthRule extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index()
    {
        // 无限级分类
        $typelist = new AuthRuleModel;
        $data = $typelist->typetree();
        View::assign('data', $data);
        $type = AuthRuleModel::select()->column('name', 'id');
        View::assign('type', $type);
        return View::fetch();
    }
    /**
     * 显示创建资源表单页.
     *
     * @return \think\Response
     */
    public function create()
    {
        // 排序功能
        $sorts = AuthRuleModel::order('id', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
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
            $validate = new AuthRuleValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = AuthRuleModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/authRule']);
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
        //
    }
    /**
     * 显示编辑资源表单页.
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function edit(int $id)
    {
        // 查询同类
        $level = AuthRuleModel::where('id', $id)->value('level');
        --$level;
        $data = AuthRuleModel::where('level', $level)->select();
        View::assign('data', $data);
        // 根据id查询
        $data1 = AuthRuleModel::find($id);
        View::assign('data1', $data1);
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
            if ($input['id'] == $input['pid']) {
                return $this->error('上级栏目不能选择自己！！');
            }
            $validate = new AuthRuleValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            unset($input['_method']);
            $input['update_time'] = time();
            $ret = AuthRuleModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/authRule']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 添加模块
    public function create1()
    {
        // 排序功能
        $sorts = AuthRuleModel::order('id', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
        return View::fetch();
    }
    public function save1(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new AuthRuleValidate;
            if (!$validate->scene('save1')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = AuthRuleModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/authRule']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    public function edit1(int $id)
    {
        $data = AuthRuleModel::find($id);
        View::assign('data', $data);
        return View::fetch();
    }
    public function update1(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new AuthRuleValidate;
            if (!$validate->scene('save1')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $input['update_time'] = time();
            $ret = AuthRuleModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/authRule']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后提交！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 添加二级菜单
    public function create2()
    {
        // 获取一级菜单
        $data = AuthRuleModel::where('pid', 1)->order('sort', 'asc')->select();
        View::assign('data', $data);
        // 排序功能
        $sorts = AuthRuleModel::order('id', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
        return View::fetch();
    }
    public function save2(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new AuthRuleValidate;
            if (!$validate->scene('save2')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = AuthRuleModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/authRule']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    public function edit2(int $id)
    {
        // 获取一级菜单
        $pid = AuthRuleModel::where('pid', 1)->order('sort', 'asc')->select();
        View::assign('pid', $pid);
        $data = AuthRuleModel::find($id);
        View::assign('data', $data);
        return View::fetch();
    }
    public function update2(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new AuthRuleValidate;
            if (!$validate->scene('save2')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $input['update_time'] = time();
            $ret = AuthRuleModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/authRule']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后提交！']);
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
            // 判断下级是否有栏目
            $ret = AuthRuleModel::where('pid', "$id")->find();
            if ($ret != null) {
                return $this->error('该栏目下有下级栏目，请删除下级栏目后再进行删除！！');
            }
            $ret = AuthRuleModel::destroy($id);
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
            $ret = AuthRuleModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax状态修改
    public function status(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = AuthRuleModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 规格选择
    public function select(Request $request)
    {
        if($this->request->isPost()){
            $input = $request->post();
            $id = $input['id'];
            $id2 = $id-1;
            $data = AuthRuleModel::where('level',$id2)->select();
            return json(['code' => 1, 'value' => $data, 'lev' => $id]);
        }else{
            return json(['code' => 0, 'msg' => '选择失败']);
        }
        return $res;
    }
    // 修改菜单状态
    public function menu(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = AuthRuleModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 批量添加
    public function adds()
    {
        $data = AuthRuleModel::where('pid', 1)->order('sort', 'asc')->select();
        View::assign('data', $data);
        return View::fetch();
    }
    // 批量保存
    public function saveall(Request $request)
    {
        $input = $request->post();
        $name = $input['name'];
        $url = strtolower($name);
        // 数据检测
        if ($input['pid'] == null || $input['name'] == null || $input['title'] == null || $input['sort'] == null) {
            return json(['code' => 0, 'msg' => '请填写所有参数']);
        }
        // 将选择框数据提取
        $arr = [];
        foreach($input['url'] as $key => $item){
            $arr[] = $key; 
        }
        // 组合数据
        $data = [];
        $sort = $input['sort'];
        foreach($arr as $key => $item){
            // 列表
            if ($item == '/index') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => $input['title'] . '列表',
                    'type' => 1,
                    'linkurl' => $url,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 1,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 添加
            if ($item == '/create') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '添加' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 保存
            if ($item == '/save') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '保存' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 编辑
            if ($item == '/edit') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '编辑' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 更新
            if ($item == '/update') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '更新' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 删除
            if ($item == '/delete') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '删除' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 状态
            if ($item == '/status') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => $input['title'] . '状态',
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 排序
            if ($item == '/sort') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => $input['title'] . '排序',
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 导入
            if ($item == '/import') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '导入' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 导出
            if ($item == '/excle') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '导出' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 批量添加
            if ($item == '/adds') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '批量添加' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            // 批量保存
            if ($item == '/saveall') {
                $data[] = [
                    'name' => $name . $item,
                    'title' => '批量保存' . $input['title'],
                    'type' => 1,
                    'linkurl' => $url . $item,
                    'pid' => $input['pid'],
                    'level' => 3,
                    'menu' => 0,
                    'status' => 1,
                    'sort' => $sort,
                    'create_time' => time(),
                    'update_time' => time()
                ];
            }
            $sort++;
        }
        $save = new AuthRuleModel;
        $save->saveAll($data);
        return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/authRule']);
    }
}
