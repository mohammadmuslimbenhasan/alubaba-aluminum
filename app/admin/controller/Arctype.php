<?php
namespace app\admin\controller;

use app\model\Arctype as ArctypeModel;
use app\model\Article as ArticleModel;
use app\validate\ArctypeValidate;
use app\BaseController;
use typetree\Typetree;
use think\facade\View;
use think\Request;
use think\Image;

class Arctype extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index()
    {
        // 无限级分类
        $type = ArctypeModel::order('sort','asc')->select();
        $typelist = new Typetree;
        $data = $typelist->typetree($type);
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
        // 无限极分类方法调用
        $typelist = new ArctypeModel;
        $data = $typelist->typetree();
        View::assign('data', $data);
        // 获取排序
        $sorts = ArctypeModel::order('id', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
        // 获取类型
        $type = $sorts['type'];
        View::assign('type', $type);
        // 模板
        $temp[1] = $sorts['temparctype'];
        $temp[2] = $sorts['temparticle'];
        View::assign('temp', $temp);
        // 获取上级栏目
        $pid = $sorts['pid'];
        View::assign('pid', $pid);
        return View::fetch();
    }
    public function adds()
    {
        // 无限极分类方法调用
        $typelist = new ArctypeModel;
        $data = $typelist->typetree();
        View::assign('data', $data);
        // 获取类型
        View::assign('type', 2);
        // 模板
        $temp[1] = 'product';
        $temp[2] = 'product';
        View::assign('temp', $temp);
        // 获取上级栏目
        View::assign('pid', 2);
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
            $validate = new ArctypeValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // url_type检测
            $url_type = config('app.url_type');
            if ($url_type == 1) {
                if ($input['url'] == null) {
                    return json(['code' => 0, 'msg' => '请输入URL地址！']);
                }
                // url格式化
                $input['url'] = urlformat($input['url']);
                // 重复检测
                $has = ArctypeModel::where('url', $input['url'])->find();
                if ($has) {
                    return json(['code' => 0, 'msg' => 'URL地址已存在，请修改后重试！']);
                }
            }
            // 入库
            $ret = ArctypeModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/arctype']);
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
        dump('read');
    }
    /**
     * 显示编辑资源表单页.
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function edit(int $id)
    {
        // 无限极分类方法调用
        $typelist = new ArctypeModel;
        $arctype = $typelist->typetree();
        View::assign('arctype', $arctype);
        // 根据id查询
        $data = ArctypeModel::find($id);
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
            if ($input['id'] == $input['pid']) {
                return $this->error('上级栏目不能选择自己！！');
            }
            $validate = new ArctypeValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // url_type检测
            $url_type = config('app.url_type');
            if ($url_type == 1) {
                if ($input['url'] == null) {
                    return json(['code' => 0, 'msg' => '请输入URL地址！']);
                }
                // url格式化
                $input['url'] = urlformat($input['url']);
                // 重复检测
                $has = ArctypeModel::where('id', '<>', $id)->where('url', $input['url'])->find();
                if ($has) {
                    return json(['code' => 0, 'msg' => 'URL地址已存在，请修改后重试！']);
                }
            }
            unset($input['_method']);
            $input['update_time'] = time();
            $ret = ArctypeModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/arctype']);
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
            // 判断下级是否有栏目
            $ret = ArctypeModel::where('pid', $id)->find();
            if ($ret != null) {
                return $this->error('该栏目下有下级栏目，请删除下级栏目后再进行删除！！');
            }
            $ret = ArctypeModel::destroy($id);
            // 删除文章
            $arc = ArticleModel::where('arctype_id', $id)->select();
            $arc->delete();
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
            $ret = ArctypeModel::where('id', $id)->update($input);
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
            $ret = ArctypeModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax导航显示修改
    public function nav(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = ArctypeModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    public function arccon(int $id){
        $data = ArctypeModel::where('id', $id)->find();
        View::assign('data', $data);
        return View::fetch();
    }
    public function savearccon(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            // 清除p和br
            // $input['topcon'] = str_replace('</p>','',$input['topcon']);
            // $input['topcon'] = str_replace('<p>','',$input['topcon']);
            $input['topcon'] = str_replace('<br/>','',$input['topcon']);
            // $input['bottomcon'] = str_replace('</p>','',$input['bottomcon']);
            // $input['bottomcon'] = str_replace('<p>','',$input['bottomcon']);
            $input['bottomcon'] = str_replace('<br/>','',$input['bottomcon']);
            // halt($input);
            // 入库
            $ret = ArctypeModel::update($input);
            return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/arctype']);
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 文章一键推荐
    public function state()
    {
        $data = ArctypeModel::where('temparctype', 'product')->select()->toArray();
        $num = 0;
        foreach($data as $key => $item){
            $ret = ArticleModel::where('arctype_id', $item['id'])->order('id', 'desc')->limit(1)->update(['state' => '1']);
            $num = $num + $ret;
        }
        $msg = '成功推荐 '.$num.' 篇文章。';
        return json(['code' => 1, 'msg' => $msg]);
    }
    public function saveall(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new ArctypeValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // 中文逗号转英文逗号
            $input['title'] = str_replace('，',',',$input['title']);
            // 栏目分割成数组
            $types = explode(',', $input['title']);
            // 组合数据
            $data = [];
            $sort = $input['sort']; 
            foreach ($types as $key => $item){
                $data[$key]['pid'] = $input['pid'];
                $data[$key]['title'] = $item;
                $data[$key]['sort'] = $sort;
                $data[$key]['type'] = $input['type'];
                $data[$key]['temparctype'] = $input['temparctype'];
                $data[$key]['temparticle'] = $input['temparticle'];
                $sort++;
            }
            $save = new ArctypeModel;
            $save->saveAll($data);
            // 入库
            $ret = 1;
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/arctype']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
}
