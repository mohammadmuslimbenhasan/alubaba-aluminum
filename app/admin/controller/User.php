<?php
namespace app\admin\controller;

use app\model\User as UserModel;
use app\validate\UserValidate;
use app\model\Region as RegionModel;
use app\BaseController;
use think\facade\View;
use think\Request;

class User extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index(Request $request)
    {
        $keys = ['status' => '', 'time' => '', 'keywords' => ''];
        View::assign('keys', $keys);
        $keys = $request->get();
        if ($keys != null) {
            $where = [];
            // 状态检测
            if (isset($keys['status']) and $keys['status'] != null) {
                $where[] = ['status', '=', $keys['status']];
            }else{
                $keys['status'] = '';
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
                $where[] = ['id|name|mobile|address', 'like', '%' . $keys['keywords'] . '%'];
            }else{
                $keys['keywords'] = '';
            }
            View::assign('keys', $keys);
            // 数据查询
            $data = UserModel::where($where)->whereBetweenTime('create_time', $time1,$time2)->order('id', 'desc')->paginate(['list_rows' => 10, 'query' => $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = UserModel::order('id', 'desc')->paginate(13);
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
        $province = RegionModel::where('level', 1)->select();
        View::assign('province', $province);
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
            $validate = new UserValidate;
            if (!$validate->scene('save')->check($input)) {
                return $this->error($validate->getError());
            }
            $input['password'] = md5($input['password']);
            // 入库
            $ret = UserModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/user']);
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
        // 根据id查询
        $data = UserModel::find($id);
        View::assign('data', $data);
        // 获取数据
        $province = RegionModel::where('level', 1)->select();
        View::assign('province', $province);
        $city = RegionModel::where('parent_id', $data['province_id'])->select();
        View::assign('city', $city);
        $region = RegionModel::where('parent_id', $data['city_id'])->select();
        View::assign('region', $region);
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
            $validate = new UserValidate;
            if (!$validate->scene('update')->check($input)) {
                return $this->error($validate->getError());
            }
            // 密码检测
            if ($input['password'] != null) {
                $input['password'] = md5($input['password']);
            }else{
                unset($input['password']);
            }
            $input['cookies'] = '';
            $ret = UserModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/user']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交']);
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
    // public function delete(int $id)
    // {
    //     if (request()->isAjax()) {
    //         $ret = UserModel::destroy($id);
    //         if ($ret) {
    //             return json(['code' => 1, 'msg' => '删除成功']);
    //         } else {
    //             return json(['code' => 0, 'msg' => '操作失败！']);
    //         }
    //     } else {
    //         return $this->error('非法请求！！');
    //     }
    // }
    // ajax+layui修改状态
    public function status(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            $input['cookies'] = '';
            // 入库
            $ret = UserModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 越权登录
    public function login($id)
    {
        $data = UserModel::find($id)->toArray();
        session('user', $data);
        return redirect('/user');
    }


}
