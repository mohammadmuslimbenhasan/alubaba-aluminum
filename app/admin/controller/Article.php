<?php

namespace app\admin\controller;

use app\model\Article as ArticleModel;
use app\model\Arctype as ArctypeModel;
use app\model\Recpos as RecposModel;
use app\model\Recposdata as RecposdataModel;
use app\validate\ArticleValidate;
use app\BaseController;
use think\facade\View;
use think\Request;
use think\Image;

class Article extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index(Request $request)
    {
        //无限极分类调用
        $typelist = new ArctypeModel;
        $datatype = $typelist->typetree();
        View::assign('datatype', $datatype);
        // 推荐位
        $recpos = RecposModel::where('type', 1)->select();
        View::assign('recpos', $recpos);
        $keys = ['arctype_id' => '', 'time' => '', 'keywords' => ''];
        View::assign('keys', $keys);
        $keys = $request->get();
        if ($keys != null) {
            $where = [];
            // 分类检测
            if (isset($keys['arctype_id']) and $keys['arctype_id'] != null) {
                $where[] = ['arctype_id', '=', $keys['arctype_id']];
            } else {
                $keys['arctype_id'] = '';
            }
            // 时间段检测
            if (isset($keys['time'])) {
                if ($keys['time'] != null) {
                    $time1 = substr($keys['time'], 0, 10);
                    $time2 = substr($keys['time'], -10, 10);
                    $time2 = date("Y-m-d", strtotime($time2) + 86400);
                } else {
                    $time1 = "2024-01-01";
                    $time2 = date("Y-m-d", strtotime("+1 day"));
                    $keys['time'] = '';
                }
            } else {
                $time1 = "2024-01-01";
                $time2 = date("Y-m-d", strtotime("+1 day"));
                $keys['time'] = '';
            }
            // 关键词检测
            if (isset($keys['keywords']) and $keys['keywords'] != null) {
                $where[] = ['title|desc', 'like', '%' . $keys['keywords'] . '%'];
            } else {
                $keys['keywords'] = '';
            }
            View::assign('keys', $keys);
            // 数据查询
            $data = ArticleModel::where($where)->whereBetweenTime('create_time', $time1, $time2)->order('id', 'desc')->paginate(['list_rows' => 10, 'query' => $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = ArticleModel::order('id', 'desc')->paginate(13);
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 显示创建资源表单页.
     *
     * @return \think\Response
     */
    public function create(Request $request)
    {
        $arctype_id = $request->get('arctype_id');
        View::assign('arctype_id', $arctype_id);
        // 读取栏目
        $typelist = new ArctypeModel;
        $data = $typelist->typetree();
        View::assign('datatype', $data);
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
            // 文章轮播图检测
            if (isset($input['litpics'])) {
                $input['litpics'] = json_encode($input['litpics']);
            }
            // url_type检测
            // $url_type = config('app.url_type');
            // if ($url_type == 1) {
            //     if ($input['url'] == null) {
            //         return json(['code' => 0, 'msg' => '请输入URL地址！']);
            //     }
            //     // url格式化
            //     $input['url'] = urlformat($input['url']);
            //     // 重复检测
            //     $has = ArticleModel::where('url', $input['url'])->find();
            //     if ($has) {
            //         return json(['code' => 0, 'msg' => 'URL地址已存在，请修改后重试！']);
            //     }
            // }
            // halt($input);
            if ($input['desc'] == null) {
                //去除html标签
                $body = strip_tags($input['body']);
                //去除空白
                $content = preg_replace("/\s|　/", "", $body);
                // 去除 &nbsp;
                $content = str_replace('&nbsp;', '', $content);
                // 截取汉字
                $input['desc'] = mb_substr($content, 0, 100, "UTF-8");
                // 去除 &nbsp;
                $input['desc'] = str_replace('&nbsp;', '', $input['desc']);
            }
            $validate = new ArticleValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            // 发布时间
            if ($input['create_time'] == null) {
                unset($input['create_time']);
            } else {
                $input['create_time'] = strtotime($input['create_time']);
            }
            // 入库
            $ret = ArticleModel::create($input);
            $type = $input['arctype_id'];
            if ($ret) {
                $url = '/' . config('app.path') . '/article/create?arctype_id=' . $type;
                return json(['code' => 1, 'msg' => '添加成功', 'url' => $url]);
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
        $iddata = ArticleModel::find($id);
        if ($iddata['litpics'] != null) {
            $iddata['litpics'] = json_decode($iddata['litpics']);
        }
        // 读取栏目
        $typelist = new ArctypeModel;
        $data = $typelist->typetree();
        View::assign('datatype', $data);
        View::assign('data', $iddata);
        return View::fetch();
    }
    /**
     * 保存更新的资源
     *
     * @param  \think\Request  $request
     * @param  int  $id
     * @return \think\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            // 文章轮播图检测
            if (isset($input['litpics'])) {
                $input['litpics'] = json_encode($input['litpics']);
            } else {
                $input['litpics'] = null;
            }
            // url_type检测
            // $url_type = config('app.url_type');
            // if ($url_type == 1) {
            //     if ($input['url'] == null) {
            //         return json(['code' => 0, 'msg' => '请输入URL地址！']);
            //     }
            //     // url格式化
            //     $input['url'] = urlformat($input['url']);
            //     // 重复检测
            //     $has = ArticleModel::where('id', '<>', $id)->where('url', $input['url'])->find();
            //     if ($has) {
            //         return json(['code' => 0, 'msg' => 'URL地址已存在，请修改后重试！']);
            //     }
            // }
            if ($input['desc'] == null) {
                //去除html标签
                $body = strip_tags($input['body']);
                //去除空白
                $content = preg_replace("/\s|　/", "", $body);
                // 去除 &nbsp;
                $content = str_replace('&nbsp;', '', $content);
                // 截取汉字
                $input['desc'] = mb_substr($content, 0, 100, "UTF-8");
            }
            $input['desc'] = str_replace('&nbsp;', '', $input['desc']);
            $validate = new ArticleValidate;
            if (!$validate->check($input)) {
                return $this->error($validate->getError());
            }
            unset($input['_method']);
            $input['create_time'] = strtotime($input['create_time']);
            $ret = ArticleModel::where('id', $id)->update($input);
            // return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/article']);
            if ($ret) {
                $url = '/' . config('app.path') . '/article?arctype_id=' . $input['arctype_id'];
                return json(['code' => 1, 'msg' => '修改成功', 'url' => $url]);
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
            $ret = ArticleModel::destroy($id);
            $rid = RecposdataModel::where('article_id', $id)->value('id');
            $ret2 = RecposdataModel::destroy($rid);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    //修改推荐
    public function state(Request $request, $id)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = ArticleModel::where('id', $id)->update($input);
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
            $ret = ArticleModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 图片文档批量上传
    // 图片上传处理
    public function uploadall()
    {
        // 读取栏目
        $typelist = new ArctypeModel;
        $data = $typelist->typetree();
        View::assign('datatype', $data);
        // 读取最后一次arctype_id
        $tid = ArticleModel::order('id', 'desc')->limit(1)->value('arctype_id');
        if ($tid == null) {
            $tid = ArctypeModel::where('pid', 2)->order('sort', 'desc')->limit(1)->value('id');
            $arctype_id = $tid;
            $title = ArctypeModel::where('id', $arctype_id)->value('title');
            View::assign('title', $title);
        } else {
            $arctype_id = $tid - 1;
            $type = ArctypeModel::where('id', $arctype_id)->find();
            if ($type == null) {
                $arctype_id--;
                $type = ArctypeModel::where('id', $arctype_id)->find();
            }
            if ($type == null) {
                $arctype_id--;
                $type = ArctypeModel::where('id', $arctype_id)->find();
            }
            if ($type == null) {
                $arctype_id--;
                $type = ArctypeModel::where('id', $arctype_id)->find();
            }
            if ($type->getData('type') == 5) {
                $title = "";
            } else {
                $title = $type['title'];
            }
            View::assign('title', $title);
        }
        View::assign('arctype_id', $arctype_id);
        return View::fetch();
    }
    public function saveall(Request $request)
    {
        $input = $request->post();
        // dump($input);die;
        // 检测图片是否上传
        if (!isset($input['litpics'])) {
            return $this->error('请选择图片！');
        }
        // 类型检测
        if ($input['type'] == 1) {
            if ($input['title'] == null) {
                return $this->error('请输入文字标题');
            }
            // 数组倒叙
            $input['litpics'] = array_reverse($input['litpics']);
            // 生成数据
            foreach ($input['litpics'] as $key => $value) {
                $data[$key]['title'] = $input['title'];
                $data[$key]['arctype_id'] = $input['arctype_id'];
                $data[$key]['writer'] = session('admin.user');
                $data[$key]['litpic'] = $value;
                $data[$key]['click'] = 99;
                $data[$key]['body'] = '<img src="' . $value . '" alt="' . $input['title'] . '"/>';
            }
            // 写入文章
            foreach ($data as $key => $value) {
                ArticleModel::create($value);
            }
            return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/article/uploadall']);
        } else {
            // 数组倒叙
            $input['litpics'] = array_reverse($input['litpics']);
            $input['name'] = array_reverse($input['name']);
            // 生成数据
            foreach ($input['litpics'] as $key => $value) {
                // 去除前面的数字
                $name = preg_replace('/^[0-9]*/', '', $input['name'][$key]);
                // 去除后缀
                $name = str_replace("jpg", '', $name);
                $name = str_replace("JPG", '', $name);
                $name = str_replace("png", '', $name);
                $name = str_replace("PNG", '', $name);
                $name = str_replace("gif", '', $name);
                $name = str_replace("GIF", '', $name);
                $name = str_replace("bmp", '', $name);
                $name = str_replace("BMP", '', $name);
                // 去除点
                $name = str_replace(".", '', $name);
                // 去除括号
                $name = str_replace("（", '(', $name);
                $name = str_replace("(", '', $name);
                $name = str_replace("）", ')', $name);
                $name = str_replace(")", '', $name);
                // 去除空格
                $name = str_replace(" ", '', $name);
                // 去除后面的数字
                $name = preg_replace('/[0-9]*$/', '', $name);
                $data[$key]['title'] = $name;
                $data[$key]['arctype_id'] = $input['arctype_id'];
                $data[$key]['writer'] = session('admin.user');
                $data[$key]['litpic'] = $value;
                $data[$key]['click'] = 99;
                $data[$key]['body'] = '<img src="' . $value . '" alt="' . $data[$key]['title'] . '"/>';
            }
            // 写入文章
            foreach ($data as $key => $value) {
                ArticleModel::create($value);
            }
            return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/article/uploadall']);
        }
    }
    // 移动文章
    public function move(Request $request)
    {
        $input = $request->post();
        if (!isset($input['layTableCheckbox'])) {
            return $this->error('请选择要移动的文章！');
        }
        foreach ($input['layTableCheckbox'] as $k => $v) {
            ArticleModel::where('id', $v)->update(['arctype_id' => $input['arctype_id']]);
        }
        return json(['code' => 1, 'msg' => '文章移动成功']);
    }
}
