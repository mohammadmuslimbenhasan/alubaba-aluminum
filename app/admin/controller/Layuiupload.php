<?php
namespace app\admin\controller;

use app\model\Layuiupload as LayuiuploadModel;
use app\validate\LayuiuploadValidate;
use app\BaseController;
use think\facade\View;
use think\Request;
use think\Image;

class Layuiupload extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index(Request $request)
    {
        $keys = ['keywords' => ''];
        View::assign('keys', $keys);
        $keys = $request->get();
        if ($keys != null) {
            $where = [];
            // 关键词检测
            if (isset($keys['keywords']) and $keys['keywords'] != null) {
                $where[] = ['id|title', 'like', '%' . $keys['keywords'] . '%'];
            }else{
                $keys['keywords'] = '';
            }
            View::assign('keys', $keys);
            // 数据查询
            $keywords = $keys['keywords'];
            $data = LayuiuploadModel::where($where)->order('id', 'desc')->paginate(['list_rows' => 10,'query'=> $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = LayuiuploadModel::order('id', 'desc')->paginate(13);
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
            $validate = new LayuiuploadValidate;
            if (!$validate->scene('save')->check($input)) {
                return $this->error($validate->getError());
            }
            // 多图检测
            if (isset($input['litpics'])){
                $input['litpics'] = json_encode($input['litpics']);
            }
            // halt($input);
            // 入库
            $ret = LayuiuploadModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/layuiupload']);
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
        $data = LayuiuploadModel::find($id);
        // 多图检测
        if ($data['litpics'] != null) {
            $data['litpics'] = json_decode($data['litpics'], true);
        }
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
            $validate = new LayuiuploadValidate;
            if (!$validate->scene('update')->check($input)) {
                return $this->error($validate->getError());
            }
            // 多图检测
            if (isset($input['litpics'])){
                $input['litpics'] = json_encode($input['litpics']);
            }
            $ret = LayuiuploadModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/layuiupload']);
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
    public function delete(int $id)
    {
        if (request()->isAjax()) {
            $ret = LayuiuploadModel::destroy($id);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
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
            $ret = LayuiuploadModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 图片上传
    public function uploadpic(Request $request)
    {
        // 获取表单上传文件 例如上传了001.jpg
        $file = request()->file('file');
        $filename = $file->getOriginalName();
        // 上传图片到本地服务器-系统主目录upload自定义目录pic
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'litpic/'.date('Y',time()), $file,'uniqid');
        // 替换路径
        $savename = '/uploads/' . str_replace('\\', '/', $savename);
        //获取图片后缀
        $res_extension = $file->extension();
        //  以下类型的图片才可以压缩，gif不行
        if ($res_extension == 'jpg' || $res_extension == 'jpeg' || $res_extension == 'png') {
            // 打开图片
            $image = Image::open(public_path() . $savename);
            // 按照原图的比例生成一个最大为宽度1920，高度2560的缩略图
            $image->thumb(1920, 2560)->save(public_path() . $savename);
        }
        return json(['status' => 1, 'msg' => $savename, 'filename' => $filename]);
    }
    // 视频上传
    public function uploadvideo(Request $request)
    {
        // 获取表单上传文件默认file
        $file = request()->file('file');
        $filename = $file->getOriginalName();
        // 上传视频到本地服务器-系统主目录upload自定义目录video
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'video/'.date('Y',time()), $file,'uniqid');
        // 替换路径
        $savename = '/uploads/' . str_replace('\\', '/', $savename);
        return json(['status' => 1, 'msg' => $savename, 'filename' => $filename]);
    }
    // 文件上传
    public function uploadfile(Request $request)
    {
        // 获取表单上传文件默认file
        $file = request()->file('file');
        $filename = $file->getOriginalName();
        // 上传文件到本地服务器-系统主目录upload自定义目录file
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'file/'.date('Y',time()), $file,'uniqid');
        // 替换路径
        $savename = '/uploads/' . str_replace('\\', '/', $savename);
        return json(['status' => 1, 'msg' => $savename, 'filename' => $filename]);
    }
}
